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

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $search = trim((string) $request->query('search', ''));

        $query = User::query()
            ->agents()
            ->withCount([
                'assignedRequests as open_requests_count' => fn ($q) => $q->open(),
                'assignedRequests as completed_requests_count' => fn ($q) => $q->where('status', RequestStatus::Completed),
                'assignedRequests as overdue_requests_count' => fn ($q) => $q->overdue(),
            ]);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.staff.index', compact('members', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.staff.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = UserRole::from((string) $data['role']);

        if ($role === UserRole::Customer) {
            $role = UserRole::Staff;
        }

        $member = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $role,
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Team member {$member->name} added successfully.");
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);
        abort_unless($user->isAgent(), 404);

        return view('admin.staff.edit', ['member' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isAgent(), 404);

        $data = $request->validated();
        $role = UserRole::from((string) $data['role']);
        $isActive = $request->boolean('is_active');

        if ($user->id === $request->user()->id) {
            $role = UserRole::Admin;
            $isActive = true;
        }

        $attributes = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $role,
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $isActive,
        ];

        if (! empty($data['password'])) {
            $attributes['password'] = $data['password'];
        }

        $user->update($attributes);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Team member {$user->name} updated.");
    }
}
