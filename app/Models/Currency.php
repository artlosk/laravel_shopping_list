<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'decimal_places',
    ];

    protected $casts = [
        'decimal_places' => 'integer',
    ];

    public function userSettings(): HasMany
    {
        return $this->hasMany(UserSetting::class, 'currency_code', 'code');
    }

    public static function findByCode(string $code): ?self
    {
        return static::where('code', $code)->first();
    }

    public static function getAllCurrencies(): \Illuminate\Database\Eloquent\Collection
    {
        return static::orderBy('code')->get();
    }
}
