<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            [
                'code' => 'KGS',
                'name' => 'Киргизский сом',
                'symbol' => 'сом',
                'decimal_places' => 2,
            ],
            [
                'code' => 'USD',
                'name' => 'Доллар США',
                'symbol' => '$',
                'decimal_places' => 2,
            ],
            [
                'code' => 'EUR',
                'name' => 'Евро',
                'symbol' => '€',
                'decimal_places' => 2,
            ],
            [
                'code' => 'RUB',
                'name' => 'Российский рубль',
                'symbol' => '₽',
                'decimal_places' => 2,
            ],
        ];

        foreach ($currencies as $currency) {
            \DB::table('currencies')->insert(array_merge($currency, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
