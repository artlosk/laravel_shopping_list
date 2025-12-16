<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worksheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Связь с таблицей users');
            $table->string('title')->comment('Название списка покупок');
            $table->enum('status', ['active', 'completed'])->default('active')->comment('Статус списка');
            $table->decimal('total_sum', 10, 2)->nullable()->comment('Общая сумма трат по списку');
            $table->boolean('is_manual_total')->default(false)->comment('Флаг ручного ввода общей суммы');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->index('user_id');
            $table->index(['user_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worksheets');
    }
};
