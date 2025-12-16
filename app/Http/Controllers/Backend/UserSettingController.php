<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreUserSettingRequest;
use App\Http\Requests\Backend\UpdateUserSettingRequest;
use App\Services\Backend\UserSettingFilterService;
use App\Models\User;
use App\Models\UserSetting;
use App\Models\Currency;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserSettingController extends Controller
{
    public function __construct(
        protected UserSettingFilterService $filterService
    )
    {
    }

    public function index(Request $request): View
    {
        $userSettings = $this->filterService->getFilteredUserSettings($request, 15);
        $users = User::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();

        return view('backend.user-settings.index', compact('userSettings', 'users', 'currencies'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        return view('backend.user-settings.create', compact('users', 'currencies'));
    }

    public function store(StoreUserSettingRequest $request): RedirectResponse
    {
        UserSetting::create($request->validated());

        return redirect()->route('backend.user-settings.index')
            ->with('success', 'Настройки пользователя успешно созданы.');
    }

    public function show(UserSetting $userSetting): View
    {
        $userSetting->load(['user', 'currency']);
        return view('backend.user-settings.show', compact('userSetting'));
    }

    public function edit(UserSetting $userSetting): View
    {
        $users = User::orderBy('name')->get();
        $currencies = Currency::orderBy('code')->get();
        return view('backend.user-settings.edit', compact('userSetting', 'users', 'currencies'));
    }

    public function update(UpdateUserSettingRequest $request, UserSetting $userSetting): RedirectResponse
    {
        $userSetting->update($request->validated());

        return redirect()->route('backend.user-settings.index')
            ->with('success', 'Настройки пользователя успешно обновлены.');
    }

    public function destroy(UserSetting $userSetting): RedirectResponse
    {
        $userSetting->delete();

        return redirect()->route('backend.user-settings.index')
            ->with('success', 'Настройки пользователя успешно удалены.');
    }
}
