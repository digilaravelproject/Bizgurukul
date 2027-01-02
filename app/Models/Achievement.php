<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Achievement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'short_title',
        'target_amount',
        'start_date',
        'end_date',
        'reward_type',
        'reward_description',
        'reward_image',
        'priority',
        'status',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'status' => 'boolean',
    ];

    public function userAchievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('achievements.status', true);
    }

    public function scopeNotExpired($query)
    {
        $now = now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('achievements.end_date')
              ->orWhere('achievements.end_date', '>=', $now);
        });
    }

    public function getRewardImageUrlAttribute(): ?string
    {
        return $this->reward_image
            ? asset('storage/' . $this->reward_image)
            : null;
    }
}
