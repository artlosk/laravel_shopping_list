<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worksheet_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('worksheet_id')->comment('Связь с таблицей worksheets');
            $table->unsignedBigInteger('user_id')->comment('Связь с таблицей users');
            $table->string('name')->comment('Название товара');
            $table->string('quantity')->default('1.0')->comment('Количество товара (строка для поддержки дробных значений)');
            $table->boolean('is_buy')->default(false)->comment('Статус покупки: true - куплен, false - не куплен');
            $table->decimal('price', 10, 2)->nullable()->comment('Цена товара');
            $table->timestamps();
            
            $table->foreign('worksheet_id')->references('id')->on('worksheets')->onDelete('cascade');
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->index('worksheet_id');
            $table->index('user_id');
            $table->index(['worksheet_id', 'is_buy']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worksheet_items');
    }
};
