<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Worksheet extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'status',
        'total_sum',
        'is_manual_total',
    ];

    protected $casts = [
        'total_sum' => 'decimal:2',
        'is_manual_total' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(WorksheetItem::class);
    }

    public static function getActiveForUser(int $userId)
    {
        return static::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public static function getCompletedForUser(int $userId)
    {
        return static::where('user_id', $userId)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function markAsCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function markAsActive(): void
    {
        $this->update(['status' => 'active']);
    }

    public function getCalculatedTotal(): float
    {
        return $this->items()
            ->where('is_buy', true)
            ->whereNotNull('price')
            ->sum('price');
    }

    public function updateTotal(): void
    {
        $total = $this->getCalculatedTotal();
        $this->update([
            'total_sum' => $total,
            'is_manual_total' => false,
        ]);
    }
}
