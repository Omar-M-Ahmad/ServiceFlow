<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = User::query()
            ->customers()
            ->withCount([
                'customerRequests as total_requests_count',
                'customerRequests as open_requests_count' => fn ($q) => $q->open(),
            ]);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $customers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search', 'status'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.customers.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $customer = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => UserRole::Customer,
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', "Customer {$customer->name} added successfully.");
    }

    public function show(User $user): View
    {
        $this->authorize('viewAny', User::class);
        abort_unless($user->isCustomer(), 404);

        $requests = $user->customerRequests()
            ->with(['category:id,name,color', 'assignee:id,name'])
            ->latest('created_at')
            ->paginate(10);

        $stats = [
            'total' => $user->customerRequests()->count(),
            'open' => $user->customerRequests()->open()->count(),
            'completed' => $user->customerRequests()->where('status', RequestStatus::Completed)->count(),
        ];

        return view('admin.customers.show', [
            'customer' => $user,
            'requests' => $requests,
            'stats' => $stats,
        ]);
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);
        abort_unless($user->isCustomer(), 404);

        return view('admin.customers.edit', ['customer' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isCustomer(), 404);

        $data = $request->validated();
        $attributes = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => UserRole::from((string) $data['role']),
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($data['password'])) {
            $attributes['password'] = $data['password'];
        }

        $user->update($attributes);

        return redirect()
            ->route('admin.customers.show', $user)
            ->with('success', 'Customer updated successfully.');
    }
}
