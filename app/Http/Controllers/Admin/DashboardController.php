<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $stats = $this->dashboardService->getAggregateStats();
        return view('admin.dashboard', compact('stats'));
    }

    public function stats(Request $request)
    {
        if ($request->has('refresh')) {
            \Illuminate\Support\Facades\Cache::forget('admin_dashboard_stats');
        }

        $period = $request->input('period', 'month');
        $month = $request->input('month');
        $date = $request->input('date');

        $response = [
            'aggregate' => $this->dashboardService->getAggregateStats(),
            'chart' => $this->dashboardService->getSalesChartData($period, $month),
        ];

        if ($date) {
            $response['custom_date'] = $this->dashboardService->getCustomDateStats($date);
        }

        return response()->json($response);
    }

}
