<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Achievement;
use App\Models\Offer;
use App\Models\UserAchievement;
use App\Models\AffiliateCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RewardReportController extends Controller
{
    /**
     * Display a comprehensive reward tracking and leaderboard dashboard.
     */
    public function index(\App\Services\AchievementService $achievementService)
    {
        try {
            $now = now();

            // 1. Achievers List (With highest achieved milestone)
            $achievers = User::whereHas('userAchievements', function ($query) {
                    $query->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                        ->whereHas('achievement');
                })
                ->with(['userAchievements' => function ($query) {
                    $query->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                        ->with('achievement') // Fix N+1: properly eager load achievement relation
                        ->join('achievements', 'user_achievements.achievement_id', '=', 'achievements.id')
                        ->whereNull('achievements.deleted_at')
                        ->select('user_achievements.*')
                        ->orderBy('achievements.target_amount', 'desc');
                }])
                ->withSum('commissions', 'amount')
                ->paginate(10, ['*'], 'achievers_page');

            // 2. Progress Tracker (Users nearing their next milestones) — bulk-loaded to avoid N+1 queries
            $currentPage = (int) request()->get('progress_page', 1);
            $perPage = 10;

            $sortedProgressStudents = Cache::remember('admin_reward_dashboard_progress_v1', 30, function () use ($now) {
                $activeAchievements = Achievement::active()
                    ->where(function ($query) use ($now) {
                        $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
                    })
                    ->where(function ($query) use ($now) {
                        $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
                    })
                    ->orderBy('priority', 'asc')
                    ->orderBy('target_amount', 'asc')
                    ->get();

                if ($activeAchievements->isEmpty()) {
                    return collect();
                }

                $activeOffers = Offer::where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNotNull('start_date')->orWhereNotNull('end_date');
                    })
                    ->get(['start_date', 'end_date']);

                // Preload all unlocked/claimed user achievements in 1 query
                $userAchievementsByUser = DB::table('user_achievements')
                    ->join('achievements', 'user_achievements.achievement_id', '=', 'achievements.id')
                    ->whereNull('achievements.deleted_at')
                    ->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                    ->select(
                        'user_achievements.user_id',
                        'user_achievements.achievement_id',
                        'user_achievements.status',
                        'user_achievements.claimed_at',
                        'achievements.target_amount',
                        'achievements.start_date',
                        'achievements.end_date'
                    )
                    ->get()
                    ->groupBy('user_id');

                // Precompute commission earnings per unique achievement date-range in bulk (1 query per distinct range)
                $earningsByRange = [];
                foreach ($activeAchievements as $ach) {
                    $rangeKey = ($ach->start_date ? $ach->start_date->toDateTimeString() : '') . '|' . ($ach->end_date ? $ach->end_date->toDateTimeString() : '');
                    if (isset($earningsByRange[$rangeKey])) {
                        continue;
                    }

                    $commQuery = AffiliateCommission::query()
                        ->selectRaw('affiliate_id, COALESCE(SUM(amount), 0) as total')
                        ->groupBy('affiliate_id');

                    if ($ach->start_date) {
                        $commQuery->where('created_at', '>=', $ach->start_date);
                    }
                    if ($ach->end_date) {
                        $commQuery->where('created_at', '<=', $ach->end_date);
                    }

                    foreach ($activeOffers as $offer) {
                        if (!$offer->start_date && !$offer->end_date) {
                            continue;
                        }
                        $commQuery->whereNot(function ($sub) use ($offer) {
                            if ($offer->start_date) {
                                $sub->where('created_at', '>=', $offer->start_date);
                            }
                            if ($offer->end_date) {
                                $sub->where('created_at', '<=', $offer->end_date);
                            }
                        });
                    }

                    $earningsByRange[$rangeKey] = $commQuery->pluck('total', 'affiliate_id');
                }

                $students = User::role('student')->select('id', 'name')->get();

                return $students->map(function ($user) use ($activeAchievements, $userAchievementsByUser, $earningsByRange) {
                    $userAchs = $userAchievementsByUser->get($user->id, collect());
                    $unlockedOrClaimedIds = $userAchs->pluck('achievement_id')->flip();
                    $hasAnyMilestone = $userAchs->isNotEmpty();

                    $nextAchievement = $activeAchievements->first(function ($ach) use ($unlockedOrClaimedIds) {
                        return !$unlockedOrClaimedIds->has($ach->id);
                    });

                    if (!$nextAchievement && !$hasAnyMilestone) {
                        $nextAchievement = $activeAchievements->first();
                    }

                    if (!$nextAchievement) {
                        return null;
                    }

                    $rangeKey = ($nextAchievement->start_date ? $nextAchievement->start_date->toDateTimeString() : '') . '|' . ($nextAchievement->end_date ? $nextAchievement->end_date->toDateTimeString() : '');
                    $earned = (float) ($earningsByRange[$rangeKey][$user->id] ?? 0);

                    $startDate = $nextAchievement->start_date;
                    $endDate = $nextAchievement->end_date;

                    $claimed = (float) $userAchs
                        ->where('status', 'claimed')
                        ->filter(function ($row) use ($startDate, $endDate) {
                            if ($startDate) {
                                $matchesStart = ($row->claimed_at && $row->claimed_at >= $startDate->toDateTimeString())
                                    || is_null($row->end_date)
                                    || $row->end_date >= $startDate->toDateTimeString();
                                if (!$matchesStart) {
                                    return false;
                                }
                            }
                            if ($endDate) {
                                $matchesEnd = ($row->claimed_at && $row->claimed_at <= $endDate->toDateTimeString())
                                    || is_null($row->start_date)
                                    || $row->start_date <= $endDate->toDateTimeString();
                                if (!$matchesEnd) {
                                    return false;
                                }
                            }
                            return true;
                        })
                        ->sum('target_amount');

                    $currentEarningsInRange = max(0, $earned - $claimed);
                    $targetAmount = (float) $nextAchievement->target_amount;
                    $percentage = $targetAmount > 0 ? min(100, max(0, ($currentEarningsInRange / $targetAmount) * 100)) : 100;

                    $user->achievement_info = [
                        'total_earned' => $currentEarningsInRange,
                        'next_achievement' => $nextAchievement,
                        'percentage' => $percentage,
                        'remaining_to_next' => max(0, $targetAmount - $currentEarningsInRange),
                    ];

                    return $user;
                })
                ->filter()
                ->sortBy(function ($user) {
                    return $user->achievement_info['remaining_to_next'];
                })
                ->values();
            });

            $currentItems = $sortedProgressStudents->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $progressTracker = new \Illuminate\Pagination\LengthAwarePaginator(
                $currentItems,
                $sortedProgressStudents->count(),
                $perPage,
                $currentPage,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                    'pageName' => 'progress_page',
                ]
            );

            // 3. Top Performers (Leaderboard)
            $leaderboard = User::role('student')
                ->where('hide_from_leaderboard', false)
                ->withSum('commissions', 'amount')
                ->addSelect([
                    'earliest_unlock' => UserAchievement::join('achievements', 'user_achievements.achievement_id', '=', 'achievements.id')
                        ->whereNull('achievements.deleted_at')
                        ->select('user_achievements.unlocked_at')
                        ->whereColumn('user_achievements.user_id', 'users.id')
                        ->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                        ->orderBy('user_achievements.unlocked_at', 'asc')
                        ->limit(1),
                    'max_achievement_level' => UserAchievement::join('achievements', 'user_achievements.achievement_id', '=', 'achievements.id')
                        ->whereNull('achievements.deleted_at')
                        ->select('achievements.target_amount')
                        ->whereColumn('user_achievements.user_id', 'users.id')
                        ->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                        ->orderBy('achievements.target_amount', 'desc')
                        ->limit(1)
                ])
                ->orderByRaw('CASE WHEN earliest_unlock IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('earliest_unlock', 'asc')
                ->orderBy('id', 'asc')
                ->orderBy('max_achievement_level', 'desc')
                ->take(20)
                ->get();

            // 4. Early Achievers Timeline (Historic sequence)
            $timeline = UserAchievement::whereHas('achievement')
                ->with(['user', 'achievement'])
                ->whereIn('user_achievements.status', ['unlocked', 'claimed'])
                ->whereNotNull('user_achievements.unlocked_at')
                ->orderBy('user_achievements.unlocked_at', 'desc')
                ->paginate(15, ['*'], 'timeline_page');

            return view('admin.rewards.dashboard', compact(
                'achievers',
                'progressTracker',
                'leaderboard',
                'timeline'
            ));
        } catch (\Throwable $th) {
            Log::error("Reward Dashboard Error: " . $th->getMessage(), [
                'file' => $th->getFile(),
                'line' => $th->getLine(),
                'trace' => $th->getTraceAsString()
            ]);

            return back()->with('error', 'Ops! Something went wrong while loading the Reward Mastery dashboard. Our technical team has been notified.');
        }
    }
}
