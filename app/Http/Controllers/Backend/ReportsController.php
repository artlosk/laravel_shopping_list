<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\Api\ReportService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function __construct(
        private ReportService $reportService
    )
    {
        $this->middleware(['auth', 'permission:access-admin-panel']);
    }

    public function expenseReport(Request $request): View
    {
        $users = User::orderBy('name')->get();
        $selectedUserId = $request->input('user_id', auth()->id());
        $selectedUser = User::find($selectedUserId) ?? auth()->user();

        if (!$request->has('start_date') && !$request->has('end_date')) {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } else {
            $startDate = $request->has('start_date')
                ? Carbon::parse($request->input('start_date'))
                : null;
            $endDate = $request->has('end_date')
                ? Carbon::parse($request->input('end_date'))
                : null;
        }

        $report = $this->reportService->getExpenseReport(
            $selectedUser->id,
            $startDate,
            $endDate
        );

        return view('backend.reports.expense-report', compact(
            'report',
            'users',
            'selectedUser',
            'selectedUserId',
            'startDate',
            'endDate'
        ));
    }

    public function purchaseStats(Request $request): View
    {
        $users = User::orderBy('name')->get();
        $selectedUserId = $request->input('user_id', auth()->id());
        $selectedUser = User::find($selectedUserId) ?? auth()->user();

        if (!$request->has('start_date') && !$request->has('end_date')) {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } else {
            $startDate = $request->has('start_date')
                ? Carbon::parse($request->input('start_date'))
                : null;
            $endDate = $request->has('end_date')
                ? Carbon::parse($request->input('end_date'))
                : null;
        }

        $stats = $this->reportService->getPurchaseStats(
            $selectedUser->id,
            $startDate,
            $endDate
        );

        return view('backend.reports.purchase-stats', compact(
            'stats',
            'users',
            'selectedUser',
            'selectedUserId',
            'startDate',
            'endDate'
        ));
    }

    public function topProducts(Request $request): View
    {
        $users = User::orderBy('name')->get();
        $selectedUserId = $request->input('user_id', auth()->id());
        $selectedUser = User::find($selectedUserId) ?? auth()->user();

        if (!$request->has('start_date') && !$request->has('end_date')) {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } else {
            $startDate = $request->has('start_date')
                ? Carbon::parse($request->input('start_date'))
                : null;
            $endDate = $request->has('end_date')
                ? Carbon::parse($request->input('end_date'))
                : null;
        }
        $limit = (int)$request->input('limit', 10);

        $topProducts = $this->reportService->getTopProducts(
            $selectedUser->id,
            $startDate,
            $endDate,
            $limit
        );

        return view('backend.reports.top-products', compact(
            'topProducts',
            'users',
            'selectedUser',
            'selectedUserId',
            'startDate',
            'endDate',
            'limit'
        ));
    }
}

