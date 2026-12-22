<?php

namespace App\Http\Controllers;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Http\Requests\StoreServiceRequestRequest;
use App\Http\Requests\UpdateServiceRequestRequest;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Services\ServiceRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function __construct(public ServiceRequestService $serviceRequestService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $this->authorize('viewAny', ServiceRequest::class);

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $priority = (string) $request->query('priority', '');
        $categoryId = (string) $request->query('category', '');
        $assignedTo = (string) $request->query('assigned_to', '');
        $sort = (string) $request->query('sort', 'latest');

        $query = ServiceRequest::query()
            ->visibleTo($user)
            ->with(['category:id,name,color', 'customer:id,name,email,company', 'assignee:id,name']);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery
                    ->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('company', 'like', "%{$search}%");
                    });
            });
        }

        if ($status === 'overdue') {
            $query->overdue();
        } elseif ($status === 'open') {
            $query->open();
        } elseif (in_array($status, RequestStatus::values(), true)) {
            $query->where('status', $status);
        }

        if (in_array($priority, RequestPriority::values(), true)) {
            $query->where('priority', $priority);
        }

        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $query->where('service_category_id', (int) $categoryId);
        }

        if ($user->isAdmin() && $assignedTo !== '') {
            if ($assignedTo === 'unassigned') {
                $query->whereNull('assigned_to');
            } elseif (ctype_digit($assignedTo)) {
                $query->where('assigned_to', (int) $assignedTo);
            }
        }

        match ($sort) {
            'oldest' => $query->oldest('created_at'),
            'due_date' => $query->orderByRaw('due_date IS NULL')->orderBy('due_date'),
            'priority' => $query->orderByRaw("CASE priority WHEN 'urgent' THEN 4 WHEN 'high' THEN 3 WHEN 'normal' THEN 2 ELSE 1 END DESC")->latest('created_at'),
            'updated' => $query->latest('updated_at'),
            default => $query->latest('created_at'),
        };

        $requests = $query->paginate(12)->withQueryString();

        $categories = ServiceCategory::query()->ordered()->get(['id', 'name', 'color']);
        $agents = $user->isAdmin()
            ? User::query()->agents()->active()->orderBy('name')->get(['id', 'name'])
            : collect();

        return view('requests.index', compact(
            'requests',
            'categories',
            'agents',
            'search',
            'status',
            'priority',
            'categoryId',
            'assignedTo',
            'sort',
        ));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', ServiceRequest::class);

        $categories = ServiceCategory::query()->active()->ordered()->get();
        $customers = $request->user()->isAdmin()
            ? User::query()->customers()->active()->orderBy('name')->get(['id', 'name', 'company', 'email'])
            : collect();
        $agents = $request->user()->isAdmin()
            ? User::query()->agents()->active()->orderBy('name')->get(['id', 'name', 'job_title'])
            : collect();

        return view('requests.create', compact('categories', 'customers', 'agents'));
    }

    public function store(StoreServiceRequestRequest $request): RedirectResponse
    {
        /** @var array<int, UploadedFile> $files */
        $files = array_values($request->file('attachments', []));

        $serviceRequest = $this->serviceRequestService->create(
            $request->validated(),
            $request->user(),
            $files,
        );

        return redirect()
            ->route('requests.show', $serviceRequest)
            ->with('success', "Service request {$serviceRequest->reference_number} submitted successfully.");
    }

    public function show(Request $request, ServiceRequest $serviceRequest): View
    {
        $this->authorize('view', $serviceRequest);
        $user = $request->user();

        $serviceRequest->load([
            'category:id,name,color',
            'customer:id,name,email,phone,company',
            'assignee:id,name,email,job_title',
            'attachments' => fn ($query) => $query->with('user:id,name')->latest(),
        ]);

        $messagesQuery = $serviceRequest->messages()
            ->with(['user:id,name,role', 'attachments']);

        if (! $user->can('viewInternalNotes', $serviceRequest)) {
            $messagesQuery->publicOnly();
        }

        $messages = $messagesQuery->get();

        $activityLogsQuery = $serviceRequest->activityLogs()->with('user:id,name,role');
        if (! $user->can('viewInternalNotes', $serviceRequest)) {
            $activityLogsQuery->where('event', '!=', 'internal_note_added');
        }

        $activityLogs = $activityLogsQuery->limit(25)->get();

        $agents = $user->isAdmin()
            ? User::query()->agents()->active()->orderBy('name')->get(['id', 'name', 'job_title'])
            : collect();

        return view('requests.show', compact('serviceRequest', 'messages', 'activityLogs', 'agents'));
    }

    public function edit(Request $request, ServiceRequest $serviceRequest): View
    {
        $this->authorize('update', $serviceRequest);

        $categories = ServiceCategory::query()->ordered()->get();
        $agents = $request->user()->isAdmin()
            ? User::query()->agents()->active()->orderBy('name')->get(['id', 'name', 'job_title'])
            : collect();

        return view('requests.edit', compact('serviceRequest', 'categories', 'agents'));
    }

    public function update(UpdateServiceRequestRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->serviceRequestService->update(
            $serviceRequest,
            $request->validated(),
            $request->user(),
        );

        return redirect()
            ->route('requests.show', $serviceRequest)
            ->with('success', "Request {$serviceRequest->reference_number} updated.");
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('updateStatus', $serviceRequest);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(RequestStatus::class)],
        ]);

        $newStatus = RequestStatus::from((string) $validated['status']);
        $this->serviceRequestService->updateStatus($serviceRequest, $newStatus, $request->user());

        return back()->with('success', "Status updated to {$newStatus->label()}.");
    }

    public function assign(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('assign', $serviceRequest);

        $validated = $request->validate([
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role', ['admin', 'staff']),
            ],
        ]);

        $assigneeId = ! empty($validated['assigned_to']) ? (int) $validated['assigned_to'] : null;
        $this->serviceRequestService->assign($serviceRequest, $assigneeId, $request->user());

        return back()->with('success', 'Request assignment updated.');
    }

    public function destroy(ServiceRequest $serviceRequest): RedirectResponse
    {
        $this->authorize('delete', $serviceRequest);
        $reference = $serviceRequest->reference_number;
        $serviceRequest->delete();

        return redirect()
            ->route('requests.index')
            ->with('success', "Request {$reference} has been deleted.");
    }
}
