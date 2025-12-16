<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreWorksheetRequest;
use App\Http\Requests\Backend\UpdateWorksheetRequest;
use App\Services\Backend\WorksheetFilterService;
use App\Services\Backend\WorksheetService;
use App\Models\Worksheet;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorksheetController extends Controller
{
    public function __construct(
        protected WorksheetFilterService $filterService,
        protected WorksheetService       $worksheetService
    )
    {
    }

    public function index(Request $request): View
    {
        $worksheets = $this->filterService->getFilteredWorksheets($request, 15);
        $users = User::orderBy('name')->get();

        return view('backend.worksheets.index', compact('worksheets', 'users'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        return view('backend.worksheets.create', compact('users'));
    }

    public function store(StoreWorksheetRequest $request): RedirectResponse
    {
        try {
            $this->worksheetService->createWorksheet($request->validated());

            return redirect()->route('backend.worksheets.index')
                ->with('success', 'Список покупок успешно создан.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при создании списка покупок.');
        }
    }

    public function show(Worksheet $worksheet): View
    {
        $worksheet->load(['user', 'items']);
        return view('backend.worksheets.show', compact('worksheet'));
    }

    public function edit(Worksheet $worksheet): View
    {
        $users = User::orderBy('name')->get();
        return view('backend.worksheets.edit', compact('worksheet', 'users'));
    }

    public function update(UpdateWorksheetRequest $request, Worksheet $worksheet): RedirectResponse
    {
        try {
            $this->worksheetService->updateWorksheet($worksheet, $request->validated());

            return redirect()->route('backend.worksheets.index')
                ->with('success', 'Список покупок успешно обновлен.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при обновлении списка покупок.');
        }
    }

    public function destroy(Worksheet $worksheet): RedirectResponse
    {
        try {
            $this->worksheetService->deleteWorksheet($worksheet);

            return redirect()->route('backend.worksheets.index')
                ->with('success', 'Список покупок успешно удален.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при удалении списка покупок.');
        }
    }

    public function complete(Worksheet $worksheet): RedirectResponse
    {
        try {
            $this->worksheetService->markAsCompleted($worksheet);

            return redirect()->back()
                ->with('success', 'Список покупок отмечен как завершенный.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при изменении статуса списка.');
        }
    }

    public function activate(Worksheet $worksheet): RedirectResponse
    {
        try {
            $this->worksheetService->markAsActive($worksheet);

            return redirect()->back()
                ->with('success', 'Список покупок отмечен как активный.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при изменении статуса списка.');
        }
    }
}
