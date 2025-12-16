<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Api\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function __construct(
        private ReportService $reportService
    )
    {
        $this->middleware('auth');
    }

    public function expenseReport(Request $request): View
    {
        $user = auth()->user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;

        $report = $this->reportService->getExpenseReport(
            $user->id,
            $startDate,
            $endDate
        );

        return view('frontend.reports.expense-report', compact('report', 'startDate', 'endDate'));
    }

    public function purchaseStats(Request $request): View
    {
        $user = auth()->user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;

        $stats = $this->reportService->getPurchaseStats(
            $user->id,
            $startDate,
            $endDate
        );

        return view('frontend.reports.purchase-stats', compact('stats', 'startDate', 'endDate'));
    }

    public function topProducts(Request $request): View
    {
        $user = auth()->user();

        $startDate = $request->has('start_date')
            ? Carbon::parse($request->input('start_date'))
            : null;
        $endDate = $request->has('end_date')
            ? Carbon::parse($request->input('end_date'))
            : null;
        $limit = (int)$request->input('limit', 10);

        $topProducts = $this->reportService->getTopProducts(
            $user->id,
            $startDate,
            $endDate,
            $limit
        );

        return view('frontend.reports.top-products', compact('topProducts', 'startDate', 'endDate', 'limit'));
    }
}

