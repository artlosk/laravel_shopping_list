<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreCurrencyRequest;
use App\Http\Requests\Api\UpdateCurrencyRequest;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function index(): JsonResponse
    {
        $currencies = Currency::orderBy('code')->get();

        return response()->json([
            'success' => true,
            'data' => $currencies
        ]);
    }

    public function store(StoreCurrencyRequest $request): JsonResponse
    {
        $currency = Currency::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Валюта успешно создана.',
            'data' => $currency
        ], 201);
    }

    public function show(Currency $currency): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $currency
        ]);
    }

    public function update(UpdateCurrencyRequest $request, Currency $currency): JsonResponse
    {
        $currency->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Валюта успешно обновлена.',
            'data' => $currency
        ]);
    }

    public function destroy(Currency $currency): JsonResponse
    {
        if ($currency->userSettings()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Нельзя удалить валюту, которая используется в настройках пользователей.'
            ], 422);
        }

        $currency->delete();

        return response()->json([
            'success' => true,
            'message' => 'Валюта успешно удалена.'
        ]);
    }
}
