<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorksheetItem extends Model
{
    protected $fillable = [
        'worksheet_id',
        'user_id',
        'name',
        'quantity',
        'is_buy',
        'price',
    ];

    protected $casts = [
        'is_buy' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function worksheet(): BelongsTo
    {
        return $this->belongsTo(Worksheet::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getForWorksheet(int $worksheetId)
    {
        return static::where('worksheet_id', $worksheetId)
            ->orderBy('name')
            ->get();
    }

    public static function getBoughtForWorksheet(int $worksheetId)
    {
        return static::where('worksheet_id', $worksheetId)
            ->where('is_buy', true)
            ->orderBy('name')
            ->get();
    }

    public static function getNotBoughtForWorksheet(int $worksheetId)
    {
        return static::where('worksheet_id', $worksheetId)
            ->where('is_buy', false)
            ->orderBy('name')
            ->get();
    }

    public function markAsBought(): void
    {
        $this->update(['is_buy' => true]);
    }

    public function markAsNotBought(): void
    {
        $this->update(['is_buy' => false]);
    }

    public function getTotalPrice(): float
    {
        if (!$this->price) {
            return 0;
        }

        return $this->price * (float)$this->quantity;
    }

    public function getQuantityAsFloat(): float
    {
        return (float)$this->quantity;
    }
}
