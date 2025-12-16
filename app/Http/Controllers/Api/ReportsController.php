<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\ReportService;
use App\Http\Resources\Api\WorksheetResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function __construct(
        private ReportService $reportService
    )
    {
        $this->middleware('auth:sanctum');
    }

    public function getExpenseReport(Request $request): JsonResponse
    {
        $user = Auth::user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;

        try {
            $report = $this->reportService->getExpenseReport(
                $user->id,
                $startDate,
                $endDate
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'worksheets' => WorksheetResource::collection($report['worksheets']),
                    'totalExpenses' => $report['totalExpenses'],
                    'count' => $report['count'],
                    'startDate' => $report['startDate'],
                    'endDate' => $report['endDate'],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении отчета о тратах: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getPurchaseStats(Request $request): JsonResponse
    {
        $user = Auth::user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;

        try {
            $stats = $this->reportService->getPurchaseStats(
                $user->id,
                $startDate,
                $endDate
            );

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении статистики покупок: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getTopProducts(Request $request): JsonResponse
    {
        $user = Auth::user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;
        $limit = (int)$request->input('limit', 10);

        try {
            $topProducts = $this->reportService->getTopProducts(
                $user->id,
                $startDate,
                $endDate,
                $limit
            );

            return response()->json([
                'success' => true,
                'data' => $topProducts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при получении топа товаров: ' . $e->getMessage(),
            ], 500);
        }
    }
}

