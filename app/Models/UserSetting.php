<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
        'currency_code',
        'language_code',
        'theme_mode',
        'notifications_enabled',
        'scan_count',
        'last_scan_date',
    ];

    protected $casts = [
        'notifications_enabled' => 'boolean',
        'scan_count' => 'integer',
        'last_scan_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_code', 'code');
    }

    public static function createDefaultForUser(int $userId): self
    {
        return static::create([
            'user_id' => $userId,
            'currency_code' => 'KGS',
            'language_code' => 'ru',
            'theme_mode' => 'system',
            'notifications_enabled' => true,
            'scan_count' => 0,
        ]);
    }

    public static function getOrCreateForUser(int $userId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId],
            [
                'currency_code' => 'KGS',
                'language_code' => 'ru',
                'theme_mode' => 'system',
                'notifications_enabled' => true,
                'scan_count' => 0,
            ]
        );
    }
}
