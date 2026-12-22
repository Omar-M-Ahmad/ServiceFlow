<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics): View
    {
        $days = (int) $request->query('days', 30);

        if (! in_array($days, [7, 14, 30, 90], true)) {
            $days = 30;
        }

        $metrics = $analytics->summaryMetrics();
        $trend = $analytics->requestsOverTime($days);
        $byStatus = $analytics->requestsByStatus();
        $byCategory = $analytics->requestsByCategory();
        $workload = $analytics->staffWorkload();

        return view('admin.analytics', compact(
            'days',
            'metrics',
            'trend',
            'byStatus',
            'byCategory',
            'workload',
            'analytics',
        ));
    }
}
