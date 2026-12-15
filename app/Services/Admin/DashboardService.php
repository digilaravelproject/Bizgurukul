<?php

namespace App\Services\Admin;

use App\Models\AffiliateCommission;
use App\Models\Course;
use App\Models\Bundle;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    /**
     * Get aggregated statistics for the admin dashboard.
     * Refactored to avoid IDE inference limitations and improve modularity.
     */
    public function getAggregateStats()
    {
        return Cache::remember('admin_dashboard_stats', 30, function () {
            try {
                $today = Carbon::today();
                $successStatuses = ['success', 'captured'];

                // Auto-sync hold commissions whose period has expired
                AffiliateCommission::where('status', 'on_hold')
                    ->where('available_at', '<=', now())
                    ->update(['status' => 'available']);

                // Calculate total hold commission and fetch hold details
                $totalHoldCommission = (float) AffiliateCommission::where('status', 'on_hold')
                    ->where('available_at', '>', now())
                    ->sum('amount');

                // Calculate total available commission
                $totalAvailableCommission = (float) AffiliateCommission::where('status', 'available')->sum('amount');

                $holdCommissionsDetails = AffiliateCommission::with('affiliate')
                    ->where('status', 'on_hold')
                    ->where('available_at', '>', now())
                    ->orderBy('available_at', 'asc')
                    ->get()
                    ->map(function ($commission) {
                        return [
                            'id' => $commission->id,
                            'user_name' => $commission->affiliate->name ?? 'Unknown',
                            'user_email' => $commission->affiliate->email ?? 'Unknown',
                            'amount' => (float) $commission->amount,
                            'created_at' => $commission->created_at->toIso8601String(),
                            'available_at' => $commission->available_at->toIso8601String(),
                            'remaining_seconds' => max(0, now()->diffInSeconds($commission->available_at, false)),
                        ];
                    })->toArray();

                $availableCommissionsDetails = AffiliateCommission::with('affiliate')
                    ->where('status', 'available')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($commission) {
                        return [
                            'id' => $commission->id,
                            'user_name' => $commission->affiliate->name ?? 'Unknown',
                            'user_email' => $commission->affiliate->email ?? 'Unknown',
                            'amount' => (float) $commission->amount,
                            'created_at' => $commission->created_at->toIso8601String(),
                        ];
                    })->toArray();

                $paidCommissionsDetails = AffiliateCommission::with('affiliate')
                    ->where('status', 'paid')
                    ->orderBy('processed_at', 'desc')
                    ->take(100)
                    ->get()
                    ->map(function ($commission) {
                        return [
                            'id' => $commission->id,
                            'user_name' => $commission->affiliate->name ?? 'Unknown',
                            'user_email' => $commission->affiliate->email ?? 'Unknown',
                            'amount' => (float) $commission->amount,
                            'processed_at' => $commission->processed_at ? $commission->processed_at->toIso8601String() : null,
                        ];
                    })->toArray();

                // 1. Revenue & Payment Metrics
                $paymentStats = $this->getPaymentMetrics($successStatuses, $today);

                // 2. User & Student Metrics
                $userStats = $this->getUserMetrics($today);

                // 3. Course Metrics
                $courseMetrics = $this->getCourseMetrics();

                // 4. Bundle Performance (Distribution Chart Data)
                $bundleStats = $this->getBundlePerformance($successStatuses);

                // 5. Recent Activity
                $recentRegistrations = User::latest()->take(6)->get(['id', 'name', 'email', 'profile_picture', 'created_at']);
                $recentTransactions = Payment::latest()
                    ->take(6)
                    ->with('user:id,name,profile_picture')
                    ->get(['id', 'amount', 'status', 'created_at', 'user_id']);

                return array_merge(
                    $paymentStats,
                    $userStats,
                    $courseMetrics,
                    [
                        'recent_registrations' => $recentRegistrations,
                        'recent_transactions'  => $recentTransactions,
                        'bundle_stats'         => $bundleStats,
                        'total_hold_commission' => $totalHoldCommission,
                        'total_available_commission' => $totalAvailableCommission,
                        'hold_commissions_details' => $holdCommissionsDetails,
                        'available_commissions_details' => $availableCommissionsDetails,
                        'paid_commissions_details' => $paidCommissionsDetails,
                    ],
                    // Profit Cards
                    [
                        'today_profit'        => $this->calculateProfit('today'),
                        'yesterday_profit'    => $this->calculateProfit('yesterday'),
                        'seven_days_profit'   => $this->calculateProfit('last_7_days'),
                        'thirty_days_profit'  => $this->calculateProfit('last_30_days'),
                        'all_time_profit'     => $this->calculateProfit('all_time'),
                    ]
                );

            } catch (\Exception $e) {
                Log::error('Dashboard Aggregation Total Failure: ' . $e->getMessage());
                return $this->getFallbackStats();
            }
        });
    }

    /**
     * Extract revenue and commission metrics.
     */
    private function getPaymentMetrics(array $statuses, Carbon $today): array
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        $revenueThisMonth = (float) Payment::whereIn('status', $statuses)->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('amount');
        $revenueLastMonth = (float) Payment::whereIn('status', $statuses)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('amount');

        $growthPercentage = $revenueLastMonth > 0 ? (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100 : 0;

        return [
            'total_revenue'         => (float) Payment::whereIn('status', $statuses)->sum('amount'),
            'today_revenue'         => (float) Payment::whereIn('status', $statuses)->whereDate('created_at', $today)->sum('amount'),
            'yesterday_revenue'     => (float) Payment::whereIn('status', $statuses)->whereDate('created_at', Carbon::yesterday())->sum('amount'),
            'seven_days_revenue'    => (float) Payment::whereIn('status', $statuses)->where('created_at', '>=', Carbon::now()->subDays(7))->sum('amount'),
            'thirty_days_revenue'   => (float) Payment::whereIn('status', $statuses)->where('created_at', '>=', Carbon::now()->subDays(30))->sum('amount'),
            'all_time_revenue'      => (float) Payment::whereIn('status', $statuses)->sum('amount'),
            'revenue_growth'        => round($growthPercentage, 1),
            'total_paid_commission' => (float) AffiliateCommission::paid()->sum('amount'),
            'pending_commission'    => (float) AffiliateCommission::whereIn('status', ['requested', 'processing'])->sum('amount'),
            'sales_today'           => Payment::where('status', 'success')->whereDate('created_at', $today)->count(),
        ];
    }

    /**
     * Extract user registration metrics.
     */
    private function getUserMetrics(Carbon $today): array
    {
        return [
            'total_users'     => User::role('Student')->count(),
            'new_users_today' => User::role('Student')->whereDate('created_at', $today)->count(),
            'active_students' => User::role('Student')->where('is_active', true)->count(),
        ];
    }

    /**
     * Extract course-related metrics.
     */
    private function getCourseMetrics(): array
    {
        try {
            $topCourses = Course::withCount('students')
                ->orderBy('students_count', 'desc')
                ->take(4)
                ->get(['id', 'title', 'website_price', 'thumbnail']);
        } catch (\Exception $e) {
            Log::error('Dashboard Course Metrics Error: ' . $e->getMessage());
            $topCourses = [];
        }

        return [
            'total_courses'  => Course::count(),
            'active_courses' => Course::where('is_published', true)->count(),
            'top_courses'    => $topCourses,
        ];
    }

    /**
     * Extract bundle distribution statistics.
     */
    private function getBundlePerformance(array $statuses): array
    {
        try {
            return Bundle::where('is_published', true)
                ->withCount(['payments' => function ($query) use ($statuses) {
                    $query->whereIn('status', $statuses);
                }])
                ->get()
                ->map(function ($bundle) use ($statuses) {
                    return [
                        'id'          => $bundle->id,
                        'title'       => $bundle->title,
                        'sales_count' => $bundle->payments_count,
                        'revenue'     => (float) Payment::where('bundle_id', $bundle->id)
                            ->whereIn('status', $statuses)
                            ->sum('amount'),
                    ];
                })
                ->sortByDesc('sales_count')
                ->values()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Dashboard Bundle Performance Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Safety fallback stats in case of total aggregation failure.
     */
    private function getFallbackStats(): array
    {
        return [
            'total_users' => 0, 'new_users_today' => 0, 'active_students' => 0,
            'total_courses' => 0, 'active_courses' => 0,
            'total_revenue' => 0, 'today_revenue' => 0, 'yesterday_revenue' => 0, 'seven_days_revenue' => 0, 'thirty_days_revenue' => 0, 'all_time_revenue' => 0,
            'revenue_growth' => 0, 'total_paid_commission' => 0, 'pending_commission' => 0, 'sales_today' => 0,
            'today_profit' => 0, 'yesterday_profit' => 0, 'seven_days_profit' => 0, 'thirty_days_profit' => 0, 'all_time_profit' => 0,
            'recent_registrations' => [], 'top_courses' => [], 'bundle_stats' => [], 'recent_transactions' => [],
            'total_hold_commission' => 0, 'total_available_commission' => 0, 'hold_commissions_details' => [],
            'available_commissions_details' => [],
            'paid_commissions_details' => [],
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Profit Calculation (GST-inclusive ÷ 1.18 + Affiliate Comm + 2% GW)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Calculate net admin profit for a given period.
     *
     * Formula:
     *   Base Price    = Price ÷ 1.18        (extract base from GST-inclusive price)
     *   Gateway Fee   = Price × 0.02        (2% payment gateway fee)
     *   Commission    = SUM of affiliate_commissions in the window
     *                   (DB already stores effective amount: differential for upgrades)
     *   Net Profit    = Base Price − Commission − Gateway Fee
     */
    public function getCustomDateStats(string $date): array
    {
        try {
            $targetDate = Carbon::parse($date);
            $startDate = $targetDate->copy()->startOfDay();
            $endDate = $targetDate->copy()->endOfDay();

            return [
                'date'    => $targetDate->toDateString(),
                'revenue' => (float) Payment::whereIn('status', ['success', 'captured'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->sum('amount'),
                'profit'  => $this->calculateProfitForRange($startDate, $endDate),
            ];
        } catch (\Exception $e) {
            Log::error('Dashboard Custom Date Stats Error: ' . $e->getMessage());
            return [
                'date'    => $date,
                'revenue' => 0.0,
                'profit'  => 0.0,
            ];
        }
    }

    private function calculateProfit(string $period): float
    {
        [$startDate, $endDate] = match ($period) {
            'today'        => [Carbon::today(), null],
            'yesterday'    => [Carbon::yesterday()->startOfDay(), Carbon::yesterday()->endOfDay()],
            'last_7_days'  => [Carbon::now()->subDays(7), null],
            'last_30_days' => [Carbon::now()->subDays(30), null],
            default        => [null, null],
        };

        return $this->calculateProfitForRange($startDate, $endDate);
    }

    private function calculateProfitForRange(?Carbon $startDate, ?Carbon $endDate = null): float
    {
        try {
            // 1. Total Revenue in period (Captured & Success)
            // For windowed periods, exclude redeemed CouponPackage purchases so their value is attributed to the redemption day.
            $paymentQuery = Payment::whereIn('status', ['success', 'captured']);
            if ($startDate) {
                $paymentQuery->where('created_at', '>=', $startDate);
                if ($endDate) {
                    $paymentQuery->where('created_at', '<=', $endDate);
                }
                $paymentQuery->where(function ($q) {
                        $q->where('paymentable_type', '!=', \App\Models\CouponPackage::class)
                          ->orWhereNull('paymentable_type')
                          ->orWhereNotExists(function ($sub) {
                              $sub->select(\Illuminate\Support\Facades\DB::raw(1))
                                  ->from('payments as redemptions')
                                  ->whereColumn('redemptions.coupon_id', 'payments.coupon_id')
                                  ->whereIn('redemptions.status', ['success', 'captured'])
                                  ->where(function ($p) {
                                      $p->whereNotNull('redemptions.bundle_id')
                                        ->orWhereNotNull('redemptions.course_id');
                                  });
                          });
                    });
            }

            // Include prepaid CouponPackage credit redeemed on bundle/course purchases in this window
            $prepaidCouponCredit = 0.0;
            $prepaidCouponBase = 0.0;
            if ($startDate) {
                $prepaidQuery = \Illuminate\Support\Facades\DB::table('payments')
                    ->join('coupons', 'payments.coupon_id', '=', 'coupons.id')
                    ->whereIn('payments.status', ['success', 'captured'])
                    ->where('payments.created_at', '>=', $startDate);
                if ($endDate) {
                    $prepaidQuery->where('payments.created_at', '<=', $endDate);
                }
                $prepaidStats = $prepaidQuery
                    ->whereNotNull('coupons.package_id')
                    ->where(function ($q) {
                        $q->whereNotNull('payments.bundle_id')
                          ->orWhereNotNull('payments.course_id');
                    })
                    ->selectRaw('COALESCE(SUM(payments.discount_amount), 0) as credit, COALESCE(SUM(payments.discount_amount / 1.18), 0) as base_credit')
                    ->first();

                $prepaidCouponCredit = (float) ($prepaidStats->credit ?? 0);
                $prepaidCouponBase = (float) ($prepaidStats->base_credit ?? 0);
            }

            $totalAmount = (float) $paymentQuery->sum('amount') + $prepaidCouponCredit;
            if ($totalAmount <= 0) return 0.0;

            // 2. Extract base price (guard against subtotal = 0 on non-zero payments)
            $basePrice = (float) $paymentQuery->sum(\Illuminate\Support\Facades\DB::raw('CASE WHEN subtotal IS NOT NULL AND subtotal > 0 THEN subtotal ELSE amount / 1.18 END'))
                + $prepaidCouponBase;

            // 3. Gateway Fee (2% of total collected amount)
            $gatewayFee = $totalAmount * 0.02;

            // 4. Commission (only count commissions corresponding to successful/captured payments)
            $commissionQuery = AffiliateCommission::query()
                ->whereExists(function ($query) {
                    $query->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('payments')
                        ->whereColumn('payments.user_id', 'affiliate_commissions.referred_user_id')
                        ->whereIn('payments.status', ['success', 'captured'])
                        ->where(function ($q) {
                            $q->where(function ($q2) {
                                $q2->whereColumn('payments.bundle_id', 'affiliate_commissions.reference_id')
                                   ->where('affiliate_commissions.reference_type', \App\Models\Bundle::class);
                            })
                            ->orWhere(function ($q2) {
                                $q2->whereColumn('payments.course_id', 'affiliate_commissions.reference_id')
                                   ->where('affiliate_commissions.reference_type', \App\Models\Course::class);
                            });
                        });
                });

            if ($startDate) {
                $commissionQuery->where('created_at', '>=', $startDate);
                if ($endDate) {
                    $commissionQuery->where('created_at', '<=', $endDate);
                }
            }
            $totalCommission = (float) $commissionQuery->sum('amount');

            // Net Profit = Base Price − Commission − Gateway Fee
            $netProfit = $basePrice - $totalCommission - $gatewayFee;

            return (float) round($netProfit, 2);

        } catch (\Exception $e) {
            Log::error('DashboardService@calculateProfit: ' . $e->getMessage(), ['period' => $period]);
            return 0.0;
        }
    }


    public function getSalesChartData(string $period = 'month', ?string $month = null)
    {
        $query = Payment::whereIn('status', ['success', 'captured']);
        $labels = [];
        $data = [];
        $monthsList = [];

        try {
            // Specific month breakdown (e.g., '2026-05')
            if ($month) {
                $parsed = Carbon::createFromFormat('Y-m', $month);
                $start = $parsed->copy()->startOfMonth();
                $end = $parsed->isCurrentMonth() ? Carbon::now() : $parsed->copy()->endOfMonth();
                $daysInMonth = $parsed->daysInMonth;

                $stats = $query->whereBetween('created_at', [$start, $end])
                    ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
                    ->groupBy('date')
                    ->pluck('total', 'date');

                for ($i = 1; $i <= $daysInMonth; $i++) {
                    $d = $start->copy()->day($i);
                    if ($d->gt($end) && $parsed->isCurrentMonth()) {
                        break;
                    }
                    $dateKey = $d->format('Y-m-d');
                    $labels[] = $d->format('d M');
                    $data[] = (float) ($stats[$dateKey] ?? 0);
                }

                return [
                    'labels' => $labels,
                    'data' => $data,
                    'selected_month' => $month,
                    'month_label' => $parsed->format('M Y')
                ];
            }

            switch ($period) {
                case 'week':
                    $startDate = Carbon::now()->subDays(6)->startOfDay();
                    $stats = $query->where('created_at', '>=', $startDate)
                        ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
                        ->groupBy('date')
                        ->pluck('total', 'date');

                    for ($i = 0; $i < 7; $i++) {
                        $date = $startDate->copy()->addDays($i)->format('Y-m-d');
                        $labels[] = Carbon::parse($date)->format('D');
                        $data[] = (float) ($stats[$date] ?? 0);
                    }
                    break;

                case 'month':
                    $startDate = Carbon::now()->startOfMonth();
                    $daysInMonth = Carbon::now()->daysInMonth;
                    $stats = $query->whereBetween('created_at', [$startDate, Carbon::now()->endOfMonth()])
                        ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
                        ->groupBy('date')
                        ->pluck('total', 'date');

                    for ($i = 1; $i <= $daysInMonth; $i++) {
                        $date = Carbon::createFromDate(null, null, $i)->format('Y-m-d');
                        $labels[] = (string) $i;
                        $data[] = (float) ($stats[$date] ?? 0);
                    }
                    break;

                case '6months':
                    $startDate = Carbon::now()->subMonths(5)->startOfMonth();
                    $stats = $query->where('created_at', '>=', $startDate)
                        ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
                        ->groupBy('month')
                        ->pluck('total', 'month');

                    for ($i = 0; $i < 6; $i++) {
                        $date = $startDate->copy()->addMonths($i);
                        $key = $date->format('Y-m');
                        $labels[] = $date->format('M Y');
                        $data[] = (float) ($stats[$key] ?? 0);
                        $monthsList[] = [
                            'key' => $key,
                            'label' => $date->format('M Y'),
                            'short' => $date->format('M')
                        ];
                    }
                    break;

                case 'lifetime':
                    $stats = $query
                        ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
                        ->groupBy('month')
                        ->orderBy('month', 'asc')
                        ->pluck('total', 'month');

                    foreach ($stats as $key => $total) {
                        $date = Carbon::createFromFormat('Y-m', $key);
                        $labels[] = $date->format('M Y');
                        $data[] = (float) $total;
                        $monthsList[] = [
                            'key' => $key,
                            'label' => $date->format('M Y'),
                            'short' => $date->format('M')
                        ];
                    }
                    break;
            }
        } catch (\Exception $e) {
            Log::error('Chart Data Error: ' . $e->getMessage());
            return ['labels' => [], 'data' => []];
        }

        $res = ['labels' => $labels, 'data' => $data];
        if (!empty($monthsList)) {
            $res['months'] = $monthsList;
        }
        return $res;
    }
}
