<?php

namespace App\Http\Controllers;

use App\Enums\RequestStatus;
use App\Models\RequestActivityLog;
use App\Models\ServiceRequest;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $metrics = $analytics->summaryMetrics();
            $trend = $analytics->requestsOverTime(14);
            $statusBreakdown = $analytics->requestsByStatus();
            $workload = $analytics->staffWorkload();

            $recentActivity = RequestActivityLog::query()
                ->with(['user:id,name,role', 'serviceRequest:id,reference_number,title'])
                ->latest('created_at')
                ->latest('id')
                ->limit(8)
                ->get();

            $recentRequests = ServiceRequest::query()
                ->with(['category:id,name,color', 'customer:id,name,company', 'assignee:id,name'])
                ->latest('updated_at')
                ->limit(6)
                ->get();

            return view('dashboards.admin', compact(
                'metrics',
                'trend',
                'statusBreakdown',
                'workload',
                'recentActivity',
                'recentRequests',
                'analytics',
            ));
        }

        if ($user->isStaff()) {
            $assignedQuery = ServiceRequest::query()->where('assigned_to', $user->id);

            $stats = [
                'assigned' => (clone $assignedQuery)->count(),
                'open' => (clone $assignedQuery)->open()->count(),
                'due_soon' => (clone $assignedQuery)->open()
                    ->whereNotNull('due_date')
                    ->whereBetween('due_date', [today(), today()->addDays(3)])
                    ->count(),
                'overdue' => (clone $assignedQuery)->overdue()->count(),
            ];

            $upcomingDeadlines = (clone $assignedQuery)
                ->with(['category:id,name,color', 'customer:id,name,company'])
                ->open()
                ->whereNotNull('due_date')
                ->orderBy('due_date')
                ->limit(6)
                ->get();

            $recentlyUpdated = (clone $assignedQuery)
                ->with(['category:id,name,color', 'customer:id,name,company'])
                ->latest('updated_at')
                ->limit(8)
                ->get();

            return view('dashboards.staff', compact('stats', 'upcomingDeadlines', 'recentlyUpdated'));
        }

        $myRequestsQuery = ServiceRequest::query()->where('customer_id', $user->id);

        $stats = [
            'total' => (clone $myRequestsQuery)->count(),
            'active' => (clone $myRequestsQuery)->open()->count(),
            'waiting' => (clone $myRequestsQuery)->where('status', RequestStatus::WaitingForCustomer)->count(),
            'completed' => (clone $myRequestsQuery)->where('status', RequestStatus::Completed)->count(),
        ];

        $recentRequests = (clone $myRequestsQuery)
            ->with(['category:id,name,color', 'assignee:id,name'])
            ->latest('updated_at')
            ->limit(6)
            ->get();

        $recentUpdates = RequestActivityLog::query()
            ->whereHas('serviceRequest', fn ($query) => $query->where('customer_id', $user->id))
            ->whereNotIn('event', ['internal_note_added'])
            ->with(['serviceRequest:id,reference_number,title', 'user:id,name,role'])
            ->latest('created_at')
            ->latest('id')
            ->limit(8)
            ->get();

        return view('dashboards.customer', compact('stats', 'recentRequests', 'recentUpdates'));
    }
}
