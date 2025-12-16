<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique()->comment('Код валюты по ISO 4217 (USD, EUR, KGS, RUB)');
            $table->string('name')->comment('Полное название валюты');
            $table->string('symbol')->comment('Символ валюты для отображения');
            $table->integer('decimal_places')->default(2)->comment('Количество знаков после запятой');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
