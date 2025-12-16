<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Связь с таблицей users');
            $table->string('currency_code', 3)->default('KGS')->comment('Код валюты по умолчанию');
            $table->string('language_code', 5)->default('ru')->comment('Код языка интерфейса');
            $table->string('theme_mode')->default('system')->comment('Режим темы: light, dark, system');
            $table->boolean('notifications_enabled')->default(true)->comment('Включены ли push-уведомления');
            $table->integer('scan_count')->default(0)->comment('Количество использованных сканирований за день');
            $table->date('last_scan_date')->nullable()->comment('Дата последнего использования сканера');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->foreign('currency_code')->references('code')->on('currencies')->onDelete('restrict');
            
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
