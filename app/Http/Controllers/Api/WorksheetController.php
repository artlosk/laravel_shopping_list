<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreWorksheetRequest;
use App\Http\Requests\Api\UpdateWorksheetRequest;
use App\Models\Worksheet;
use App\Services\Api\WorksheetService;
use App\Http\Resources\Api\WorksheetResource;
use App\Http\Resources\Api\WorksheetItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class WorksheetController extends Controller
{
    public function __construct(
        protected WorksheetService $worksheetService
    )
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        $filters = [];
        if ($request->has('status')) {
            $filters['status'] = $request->status;
        }

        $perPage = $request->get('per_page', 15);
        $worksheets = $this->worksheetService->getUserWorksheetsPaginated(
            $user->id,
            $filters,
            $perPage
        );

        return response()->json([
            'success' => true,
            'data' => [
                'data' => WorksheetResource::collection($worksheets->items()),
                'current_page' => $worksheets->currentPage(),
                'last_page' => $worksheets->lastPage(),
                'per_page' => $worksheets->perPage(),
                'total' => $worksheets->total(),
            ]
        ]);
    }

    public function store(StoreWorksheetRequest $request): JsonResponse
    {
        $user = Auth::user();

        $worksheet = $this->worksheetService->createWorksheet(
            $request->validated(),
            $user->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Список покупок успешно создан.',
            'data' => [
                'data' => new WorksheetResource($worksheet->load('items'))
            ]
        ], 201);
    }

    public function show(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $worksheet = $this->worksheetService->getWorksheetById($worksheet, $user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'data' => new WorksheetResource($worksheet)
            ]
        ]);
    }

    public function update(UpdateWorksheetRequest $request, Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $worksheet = $this->worksheetService->updateWorksheet(
            $worksheet,
            $request->validated(),
            $user->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Список покупок успешно обновлен.',
            'data' => [
                'data' => new WorksheetResource($worksheet)
            ]
        ]);
    }

    public function destroy(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $this->worksheetService->deleteWorksheet($worksheet, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Список покупок успешно удален.'
        ]);
    }

    public function complete(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $worksheet = $this->worksheetService->markAsCompleted($worksheet, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Список покупок отмечен как завершенный.',
            'data' => [
                'data' => new WorksheetResource($worksheet)
            ]
        ]);
    }

    public function activate(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $worksheet = $this->worksheetService->markAsActive($worksheet, $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Список покупок отмечен как активный.',
            'data' => [
                'data' => new WorksheetResource($worksheet)
            ]
        ]);
    }

    public function getUserWorksheets(): JsonResponse
    {
        $user = Auth::user();

        try {
            $worksheets = $this->worksheetService->getUserWorksheets($user->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => WorksheetResource::collection($worksheets)
                ],
                'count' => $worksheets->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке списков покупок: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getActiveWorksheets(): JsonResponse
    {
        $user = Auth::user();

        try {
            $worksheets = $this->worksheetService->getActiveWorksheets($user->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => WorksheetResource::collection($worksheets)
                ],
                'count' => $worksheets->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке активных списков: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCompletedWorksheets(): JsonResponse
    {
        $user = Auth::user();

        try {
            $worksheets = $this->worksheetService->getCompletedWorksheets($user->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => WorksheetResource::collection($worksheets)
                ],
                'count' => $worksheets->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при загрузке завершенных списков: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addItem(Request $request, Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required',
            'price' => 'nullable|numeric|min:0',
            'isBuy' => 'sometimes|boolean',
            'is_buy' => 'sometimes|boolean',
        ]);

        try {
            $itemData = $request->all();

            $quantity = $itemData['quantity'] ?? null;
            if (is_numeric($quantity)) {
                $quantity = (string)$quantity;
            } elseif (empty($quantity)) {
                $quantity = '1.0';
            } else {
                $quantity = (string)$quantity;
            }
            $itemData['quantity'] = $quantity;

            if (isset($itemData['isBuy'])) {
                $itemData['is_buy'] = $itemData['isBuy'];
                unset($itemData['isBuy']);
            }

            $item = $this->worksheetService->addItemToWorksheet(
                $worksheet,
                $itemData,
                $user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Товар успешно добавлен в список.',
                'data' => [
                    'data' => new WorksheetItemResource($item->load('worksheet'))
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при добавлении товара: ' . $e->getMessage()
            ], 500);
        }
    }

    public function recalculateTotal(Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        try {
            $updatedWorksheet = $this->worksheetService->recalculateTotalSum($worksheet, $user->id);

            return response()->json([
                'success' => true,
                'message' => 'Общая сумма пересчитана.',
                'data' => [
                    'data' => new WorksheetResource($updatedWorksheet->load('items'))
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при пересчете суммы: ' . $e->getMessage()
            ], 500);
        }
    }

    public function saveManualTotal(Request $request, Worksheet $worksheet): JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'totalSum' => 'sometimes|numeric|min:0',
            'total_sum' => 'sometimes|numeric|min:0',
        ]);

        try {
            $totalSum = $request->input('totalSum') ?? $request->input('total_sum');

            if ($totalSum === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Сумма обязательна для заполнения.'
                ], 422);
            }

            $updatedWorksheet = $this->worksheetService->saveManualTotalSum(
                $worksheet,
                (float)$totalSum,
                $user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Ручная сумма сохранена.',
                'data' => [
                    'data' => new WorksheetResource($updatedWorksheet->load('items'))
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при сохранении ручной суммы: ' . $e->getMessage()
            ], 500);
        }
    }
}
