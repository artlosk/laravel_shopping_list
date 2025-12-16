<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserSettingRequest;
use App\Http\Requests\Api\UpdateUserSettingRequest;
use App\Models\UserSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class UserSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(): JsonResponse
    {
        $user = Auth::user();

        $userSettings = UserSetting::where('user_id', $user->id)
            ->with(['currency'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $userSettings
        ]);
    }

    public function store(StoreUserSettingRequest $request): JsonResponse
    {
        $user = Auth::user();

        $userSetting = UserSetting::create([
            'user_id' => $user->id,
            ...$request->validated(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Настройки пользователя успешно созданы.',
            'data' => $userSetting->load('currency')
        ], 201);
    }

    public function show(UserSetting $userSetting): JsonResponse
    {
        $user = Auth::user();

        if ($userSetting->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен.'
            ], 403);
        }

        $userSetting->load(['currency', 'user']);

        return response()->json([
            'success' => true,
            'data' => $userSetting
        ]);
    }

    public function update(UpdateUserSettingRequest $request, UserSetting $userSetting): JsonResponse
    {
        $user = Auth::user();

        if ($userSetting->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен.'
            ], 403);
        }

        $userSetting->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Настройки пользователя успешно обновлены.',
            'data' => $userSetting->load('currency')
        ]);
    }

    public function destroy(UserSetting $userSetting): JsonResponse
    {
        $user = Auth::user();

        if ($userSetting->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен.'
            ], 403);
        }

        $userSetting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Настройки пользователя успешно удалены.'
        ]);
    }

    public function getOrCreate(): JsonResponse
    {
        $user = Auth::user();

        $userSetting = UserSetting::getOrCreateForUser($user->id);
        $userSetting->load('currency');

        return response()->json([
            'success' => true,
            'data' => $userSetting
        ]);
    }
}
