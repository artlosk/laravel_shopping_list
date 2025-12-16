<?php

use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::get('/health', function () {
        return response()->json(['status' => 'ok', 'timestamp' => now()]);
    });

    // API Authentication Routes (без аутентификации)
    Route::prefix('auth')->group(function () {
        Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
        Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
        Route::post('/social-login', [App\Http\Controllers\Api\AuthController::class, 'socialLogin']);
        Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout'])
            ->middleware('auth:sanctum');
        Route::get('/me', [App\Http\Controllers\Api\AuthController::class, 'me'])
            ->middleware('auth:sanctum');
        Route::post('/refresh', [App\Http\Controllers\Api\AuthController::class, 'refresh'])
            ->middleware('auth:sanctum');
    });

    // API роуты с Basic Auth (логин/пароль) - используем кастомный middleware для JSON ответов
    Route::middleware(['auth.api.basic', 'throttle:api'])->group(function () {
        
        // Posts API с Basic Auth
        Route::prefix('posts')->group(function () {
            Route::get('/', [PostController::class, 'index'])
                ->middleware('check.permission:read-posts');
            Route::get('/{post}', [PostController::class, 'show'])
                ->middleware('check.permission:read-posts');
            Route::post('/', [PostController::class, 'store'])
                ->middleware('check.permission:create-posts');
            Route::put('/{post}', [PostController::class, 'update'])
                ->middleware('check.permission:edit-posts');
            Route::delete('/{post}', [PostController::class, 'destroy'])
                ->middleware('check.permission:delete-posts');
            Route::get('/user/{user}', [PostController::class, 'getUserPosts'])
                ->middleware('check.permission:read-posts')
                ->name('posts.user');
        });
    });

    // API роуты с Sanctum Token Auth
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

        // Shopping List API Routes
        Route::prefix('currencies')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\CurrencyController::class, 'index']);
            Route::post('/', [App\Http\Controllers\Api\CurrencyController::class, 'store']);
            Route::get('/{currency}', [App\Http\Controllers\Api\CurrencyController::class, 'show']);
            Route::put('/{currency}', [App\Http\Controllers\Api\CurrencyController::class, 'update']);
            Route::delete('/{currency}', [App\Http\Controllers\Api\CurrencyController::class, 'destroy']);
        });

        Route::prefix('worksheets')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\WorksheetController::class, 'index']);
            Route::post('/', [App\Http\Controllers\Api\WorksheetController::class, 'store']);
            Route::get('/user', [App\Http\Controllers\Api\WorksheetController::class, 'getUserWorksheets']);
            Route::get('/active', [App\Http\Controllers\Api\WorksheetController::class, 'getActiveWorksheets']);
            Route::get('/completed', [App\Http\Controllers\Api\WorksheetController::class, 'getCompletedWorksheets']);
            Route::get('/{worksheet}', [App\Http\Controllers\Api\WorksheetController::class, 'show']);
            Route::put('/{worksheet}', [App\Http\Controllers\Api\WorksheetController::class, 'update']);
            Route::delete('/{worksheet}', [App\Http\Controllers\Api\WorksheetController::class, 'destroy']);
            Route::post('/{worksheet}/complete', [App\Http\Controllers\Api\WorksheetController::class, 'complete']);
            Route::post('/{worksheet}/activate', [App\Http\Controllers\Api\WorksheetController::class, 'activate']);
            Route::post('/{worksheet}/items', [App\Http\Controllers\Api\WorksheetController::class, 'addItem']);
            Route::patch('/{worksheet}/recalculate', [App\Http\Controllers\Api\WorksheetController::class, 'recalculateTotal']);
            Route::patch('/{worksheet}/manual-total', [App\Http\Controllers\Api\WorksheetController::class, 'saveManualTotal']);
        });

        Route::prefix('user-settings')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\UserSettingController::class, 'index']);
            Route::post('/', [App\Http\Controllers\Api\UserSettingController::class, 'store']);
            Route::get('/get-or-create', [App\Http\Controllers\Api\UserSettingController::class, 'getOrCreate']);
            Route::get('/{userSetting}', [App\Http\Controllers\Api\UserSettingController::class, 'show']);
            Route::put('/{userSetting}', [App\Http\Controllers\Api\UserSettingController::class, 'update']);
            Route::delete('/{userSetting}', [App\Http\Controllers\Api\UserSettingController::class, 'destroy']);
        });

        Route::prefix('worksheet-items')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\WorksheetItemController::class, 'index']);
            Route::post('/', [App\Http\Controllers\Api\WorksheetItemController::class, 'store']);
            Route::post('/batch', [App\Http\Controllers\Api\WorksheetItemController::class, 'batchStore']);
            Route::post('/batch-update', [App\Http\Controllers\Api\WorksheetItemController::class, 'batchUpdate']);
            Route::get('/user/items', [App\Http\Controllers\Api\WorksheetItemController::class, 'getUserItems']);
            Route::delete('/by-worksheet/{worksheet}', [App\Http\Controllers\Api\WorksheetItemController::class, 'deleteByWorksheet']);
            Route::get('/{worksheetItem}', [App\Http\Controllers\Api\WorksheetItemController::class, 'show']);
            Route::put('/{worksheetItem}', [App\Http\Controllers\Api\WorksheetItemController::class, 'update']);
            Route::delete('/{worksheetItem}', [App\Http\Controllers\Api\WorksheetItemController::class, 'destroy']);
            Route::post('/{worksheetItem}/mark-bought', [App\Http\Controllers\Api\WorksheetItemController::class, 'markAsBought']);
            Route::post('/{worksheetItem}/mark-not-bought', [App\Http\Controllers\Api\WorksheetItemController::class, 'markAsNotBought']);
        });

        // Reports API Routes
        Route::prefix('reports')->group(function () {
            Route::get('/expense-report', [App\Http\Controllers\Api\ReportsController::class, 'getExpenseReport']);
            Route::get('/purchase-stats', [App\Http\Controllers\Api\ReportsController::class, 'getPurchaseStats']);
            Route::get('/top-products', [App\Http\Controllers\Api\ReportsController::class, 'getTopProducts']);
        });
    });
});
