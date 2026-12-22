<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * Summary counts for the admin dashboard and analytics page.
     *
     * @return array<string, int|float>
     */
    public function summaryMetrics(): array
    {
        $total = ServiceRequest::query()->count();
        $newCount = ServiceRequest::query()->where('status', RequestStatus::New)->count();
        $inProgressCount = ServiceRequest::query()->where('status', RequestStatus::InProgress)->count();
        $completedCount = ServiceRequest::query()->where('status', RequestStatus::Completed)->count();
        $overdueCount = ServiceRequest::query()->overdue()->count();
        $unassignedCount = ServiceRequest::query()->open()->whereNull('assigned_to')->count();
        $avgCompletionHours = $this->averageCompletionHours();

        return [
            'total' => $total,
            'new' => $newCount,
            'in_progress' => $inProgressCount,
            'completed' => $completedCount,
            'overdue' => $overdueCount,
            'unassigned' => $unassignedCount,
            'completion_rate' => $total > 0 ? round(($completedCount / $total) * 100, 1) : 0.0,
            'avg_completion_hours' => $avgCompletionHours,
        ];
    }

    /**
     * Requests created per day over the last N days.
     *
     * @return list<array{date: string, label: string, count: int}>
     */
    public function requestsOverTime(int $days = 30): array
    {
        $start = today()->subDays($days - 1);

        $rows = ServiceRequest::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->where('created_at', '>=', $start->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'day');

        $series = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->toDateString();

            $series[] = [
                'date' => $key,
                'label' => $date->format('M j'),
                'count' => (int) ($rows[$key] ?? 0),
            ];
        }

        return $series;
    }

    /**
     * Breakdown of requests across every status.
     *
     * @return list<array{status: RequestStatus, label: string, count: int, percentage: float, color: string}>
     */
    public function requestsByStatus(): array
    {
        $counts = ServiceRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $grandTotal = (int) $counts->sum();
        $breakdown = [];

        foreach (RequestStatus::cases() as $status) {
            $count = (int) ($counts[$status->value] ?? 0);
            $breakdown[] = [
                'status' => $status,
                'label' => $status->label(),
                'count' => $count,
                'percentage' => $grandTotal > 0 ? round(($count / $grandTotal) * 100, 1) : 0.0,
                'color' => $status->chartColor(),
            ];
        }

        return $breakdown;
    }

    /**
     * Breakdown of requests by service category.
     *
     * @return Collection<int, array{id: int, name: string, count: int, percentage: float, color: string, is_active: bool}>
     */
    public function requestsByCategory(): Collection
    {
        $categories = ServiceCategory::query()
            ->withCount('serviceRequests')
            ->orderByDesc('service_requests_count')
            ->orderBy('name')
            ->get();

        $total = (int) $categories->sum('service_requests_count');

        return $categories->map(fn (ServiceCategory $category): array => [
            'id' => $category->id,
            'name' => $category->name,
            'count' => (int) $category->service_requests_count,
            'percentage' => $total > 0 ? round(($category->service_requests_count / $total) * 100, 1) : 0.0,
            'color' => $category->chartHex(),
            'is_active' => $category->is_active,
        ]);
    }

    /**
     * Active staff and admin workload overview.
     *
     * @return Collection<int, array{user: User, open_count: int, completed_count: int, overdue_count: int}>
     */
    public function staffWorkload(): Collection
    {
        return User::query()
            ->agents()
            ->active()
            ->withCount([
                'assignedRequests as open_count' => fn ($query) => $query->open(),
                'assignedRequests as completed_count' => fn ($query) => $query->where('status', RequestStatus::Completed),
                'assignedRequests as overdue_count' => fn ($query) => $query->overdue(),
            ])
            ->orderByDesc('open_count')
            ->orderBy('name')
            ->get()
            ->map(fn (User $agent): array => [
                'user' => $agent,
                'open_count' => (int) $agent->open_count,
                'completed_count' => (int) $agent->completed_count,
                'overdue_count' => (int) $agent->overdue_count,
            ]);
    }

    /**
     * Average completion time in hours for completed requests.
     */
    public function averageCompletionHours(): float
    {
        $completed = ServiceRequest::query()
            ->where('status', RequestStatus::Completed)
            ->whereNotNull('completed_at')
            ->get(['created_at', 'completed_at']);

        if ($completed->isEmpty()) {
            return 0.0;
        }

        $totalHours = $completed->sum(function (ServiceRequest $request): float {
            $createdAt = Carbon::parse($request->created_at);
            $completedAt = Carbon::parse($request->completed_at);

            return max(0.0, $createdAt->diffInMinutes($completedAt) / 60);
        });

        return round($totalHours / $completed->count(), 1);
    }

    /**
     * Format average hours nicely (e.g., "18.5 hrs" or "2.4 days").
     */
    public function formatDuration(float $hours): string
    {
        if ($hours <= 0.0) {
            return '—';
        }

        if ($hours >= 48.0) {
            return number_format($hours / 24, 1).' days';
        }

        return number_format($hours, 1).' hrs';
    }
}
