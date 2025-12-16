<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreCurrencyRequest;
use App\Http\Requests\Backend\UpdateCurrencyRequest;
use App\Services\Backend\CurrencyFilterService;
use App\Models\Currency;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(
        protected CurrencyFilterService $filterService
    )
    {
    }

    public function index(Request $request): View
    {
        $currencies = $this->filterService->getFilteredCurrencies($request, 10);
        return view('backend.currencies.index', compact('currencies'));
    }

    public function create(): View
    {
        return view('backend.currencies.create');
    }

    public function store(StoreCurrencyRequest $request): RedirectResponse
    {
        Currency::create($request->validated());

        return redirect()->route('backend.currencies.index')
            ->with('success', 'Валюта успешно создана.');
    }

    public function show(Currency $currency): View
    {
        return view('backend.currencies.show', compact('currency'));
    }

    public function edit(Currency $currency): View
    {
        return view('backend.currencies.edit', compact('currency'));
    }

    public function update(UpdateCurrencyRequest $request, Currency $currency): RedirectResponse
    {
        $currency->update($request->validated());

        return redirect()->route('backend.currencies.index')
            ->with('success', 'Валюта успешно обновлена.');
    }

    public function destroy(Currency $currency): RedirectResponse
    {
        if ($currency->userSettings()->count() > 0) {
            return redirect()->route('backend.currencies.index')
                ->with('error', 'Нельзя удалить валюту, которая используется в настройках пользователей.');
        }

        $currency->delete();

        return redirect()->route('backend.currencies.index')
            ->with('success', 'Валюта успешно удалена.');
    }
}
