<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreWorksheetItemRequest;
use App\Http\Requests\Api\UpdateWorksheetItemRequest;
use App\Http\Requests\Api\BatchUpdateWorksheetItemsRequest;
use App\Services\Api\WorksheetItemApiService;
use App\Models\WorksheetItem;
use App\Models\Worksheet;
use App\Http\Resources\Api\WorksheetItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class WorksheetItemController extends Controller
{
    public function __construct(
        protected WorksheetItemApiService $worksheetItemApiService
    )
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        $filters = [];
        if ($request->has('worksheet_id')) {
            $filters['worksheet_id'] = $request->worksheet_id;
        }
        if ($request->has('is_buy')) {
            $filters['is_buy'] = $request->boolean('is_buy');
        }

        $perPage = $request->get('per_page', 15);
        $items = $this->worksheetItemApiService->getUserItems($user->id, $filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'data' => WorksheetItemResource::collection($items->items()),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ]
        ]);
    }

    public function store(StoreWorksheetItemRequest $request): JsonResponse
    {
        $user = Auth::user();

        $data = $request->validated();

        $item = $this->worksheetItemApiService->createItem($user->id, $data);

        return response()->json([
            'success' => true,
            'message' => 'Товар успешно добавлен в список.',
            'data' => [
                'data' => new WorksheetItemResource($item->load('worksheet'))
            ]
        ], 201);
    }

    public function batchStore(Request $request): JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.worksheetId' => 'required|exists:worksheets,id',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|string',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.isBuy' => 'boolean',
        ]);

        $items = collect($request->items)->map(function ($itemData) use ($user) {
            return $this->worksheetItemApiService->createItem($user->id, [
                'worksheet_id' => $itemData['worksheetId'],
                'user_id' => $user->id,
                'name' => $itemData['name'],
                'quantity' => $itemData['quantity'],
                'price' => $itemData['price'] ?? null,
                'is_buy' => $itemData['isBuy'] ?? false,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Товары успешно добавлены.',
            'data' => [
                'data' => WorksheetItemResource::collection($items),
                'count' => $items->count()
            ]
        ], 201);
    }

    public function show(WorksheetItem $worksheetItem): JsonResponse
    {
        $user = Auth::user();
        if ($worksheetItem->user_id !== $user->id) {
            abort(403, 'Доступ запрещен.');
        }

        $worksheetItem->load(['worksheet', 'user']);

        return response()->json([
            'success' => true,
            'data' => [
                'data' => new WorksheetItemResource($worksheetItem)
            ]
        ]);
    }

    public function update(UpdateWorksheetItemRequest $request, WorksheetItem $worksheetItem): JsonResponse
    {
        $user = Auth::user();

        $item = $this->worksheetItemApiService->updateItem(
            $worksheetItem,
            $user->id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Товар успешно обновлен.',
            'data' => [
                'data' => new WorksheetItemResource($item)
            ]
        ]);
    }

    public function destroy(WorksheetItem $worksheetItem): JsonResponse
    {
        $user = Auth::user();

        $this->worksheetItemApiService->deleteItem($worksheetItem, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Товар успешно удален из списка.'
        ]);
    }

    public function markAsBought(WorksheetItem $worksheetItem): JsonResponse
    {
        $user = Auth::user();

        $item = $this->worksheetItemApiService->markAsBought($worksheetItem, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Товар отмечен как купленный.',
            'data' => [
                'data' => new WorksheetItemResource($item)
            ]
        ]);
    }

    public function markAsNotBought(WorksheetItem $worksheetItem): JsonResponse
    {
        $user = Auth::user();

        $item = $this->worksheetItemApiService->markAsNotBought($worksheetItem, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Товар отмечен как некупленный.',
            'data' => [
                'data' => new WorksheetItemResource($item)
            ]
        ]);
    }

    public function getUserItems(): JsonResponse
    {
        $user = Auth::user();

        $items = $this->worksheetItemApiService->getAllUserItems($user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'data' => WorksheetItemResource::collection($items)
            ]
        ]);
    }

    public function deleteByWorksheet(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $deleted = $this->worksheetItemApiService->deleteByWorksheet($worksheet, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Все товары успешно удалены из списка.',
            'data' => ['deleted_count' => $deleted]
        ]);
    }

    public function batchUpdate(BatchUpdateWorksheetItemsRequest $request): JsonResponse
    {
        $user = Auth::user();

        $items = $this->worksheetItemApiService->batchUpdateItems(
            $user->id,
            $request->input('items')
        );

        return response()->json([
            'success' => true,
            'message' => 'Товары успешно обновлены.',
            'data' => [
                'data' => WorksheetItemResource::collection($items)
            ]
        ]);
    }
}
