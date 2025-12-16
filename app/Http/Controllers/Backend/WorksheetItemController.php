<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\StoreWorksheetItemRequest;
use App\Http\Requests\Backend\UpdateWorksheetItemRequest;
use App\Services\Backend\WorksheetItemFilterService;
use App\Services\Backend\WorksheetItemService;
use App\Models\Worksheet;
use App\Models\WorksheetItem;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorksheetItemController extends Controller
{
    public function __construct(
        protected WorksheetItemFilterService $filterService,
        protected WorksheetItemService       $worksheetItemService
    )
    {
    }

    public function index(Request $request): View
    {
        $worksheetItems = $this->filterService->getFilteredItems($request, 15);
        $worksheets = Worksheet::with('user')->orderBy('created_at', 'desc')->get();
        $users = User::orderBy('name')->get();

        return view('backend.worksheet-items.index', compact('worksheetItems', 'worksheets', 'users'));
    }

    public function create(): View
    {
        $worksheets = Worksheet::with('user')->orderBy('created_at', 'desc')->get();
        $users = User::orderBy('name')->get();
        return view('backend.worksheet-items.create', compact('worksheets', 'users'));
    }

    public function store(StoreWorksheetItemRequest $request): RedirectResponse
    {
        try {
            $this->worksheetItemService->createWorksheetItem($request->validated());

            return redirect()->route('backend.worksheet-items.index')
                ->with('success', 'Товар успешно добавлен в список.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при добавлении товара.');
        }
    }

    public function show(WorksheetItem $worksheetItem): View
    {
        $worksheetItem->load(['worksheet', 'user']);
        return view('backend.worksheet-items.show', compact('worksheetItem'));
    }

    public function edit(WorksheetItem $worksheetItem): View
    {
        $worksheets = Worksheet::with('user')->orderBy('created_at', 'desc')->get();
        $users = User::orderBy('name')->get();
        return view('backend.worksheet-items.edit', compact('worksheetItem', 'worksheets', 'users'));
    }

    public function update(UpdateWorksheetItemRequest $request, WorksheetItem $worksheetItem): RedirectResponse
    {
        try {
            $this->worksheetItemService->updateWorksheetItem($worksheetItem, $request->validated());

            return redirect()->route('backend.worksheet-items.index')
                ->with('success', 'Товар успешно обновлен.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при обновлении товара.');
        }
    }

    public function destroy(WorksheetItem $worksheetItem): RedirectResponse
    {
        try {
            $this->worksheetItemService->deleteWorksheetItem($worksheetItem);

            return redirect()->route('backend.worksheet-items.index')
                ->with('success', 'Товар успешно удален из списка.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка при удалении товара.');
        }
    }
}
