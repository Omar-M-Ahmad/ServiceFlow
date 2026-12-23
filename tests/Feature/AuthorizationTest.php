<?php

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('customer cannot view another customers service request', function (): void {
    $customerA = User::factory()->customer()->create();
    $customerB = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $requestB = ServiceRequest::factory()->create([
        'customer_id' => $customerB->id,
        'service_category_id' => $category->id,
    ]);

    $this->actingAs($customerA)
        ->get(route('requests.show', $requestB))
        ->assertForbidden();

    $this->actingAs($customerA)
        ->get(route('requests.index'))
        ->assertOk()
        ->assertDontSee($requestB->reference_number);
});

test('staff can only view requests assigned to them', function (): void {
    $staffA = User::factory()->staff()->create();
    $staffB = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $assignedToA = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staffA->id,
        'service_category_id' => $category->id,
        'title' => 'Assigned to Staff A',
    ]);

    $assignedToB = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staffB->id,
        'service_category_id' => $category->id,
        'title' => 'Assigned to Staff B',
    ]);

    $this->actingAs($staffA)
        ->get(route('requests.show', $assignedToA))
        ->assertOk();

    $this->actingAs($staffA)
        ->get(route('requests.show', $assignedToB))
        ->assertForbidden();

    $this->actingAs($staffA)
        ->get(route('requests.index'))
        ->assertOk()
        ->assertSee('Assigned to Staff A')
        ->assertDontSee('Assigned to Staff B');
});

test('only admin can access admin routes', function (): void {
    $staff = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();

    $adminUrls = [
        route('admin.analytics'),
        route('admin.customers.index'),
        route('admin.staff.index'),
        route('admin.categories.index'),
        route('admin.settings.edit'),
    ];

    foreach ($adminUrls as $url) {
        $this->actingAs($staff)->get($url)->assertForbidden();
        $this->actingAs($customer)->get($url)->assertForbidden();
    }
});

test('staff and customer cannot assign or delete requests', function (): void {
    $staff = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'service_category_id' => $category->id,
    ]);

    $this->actingAs($staff)
        ->patch(route('requests.assign', $serviceRequest), ['assigned_to' => $staff->id])
        ->assertForbidden();

    $this->actingAs($staff)
        ->delete(route('requests.destroy', $serviceRequest))
        ->assertForbidden();

    $this->actingAs($customer)
        ->delete(route('requests.destroy', $serviceRequest))
        ->assertForbidden();
});

test('public demo blocks protected administrative and account writes in production', function (): void {
    $admin = User::factory()->admin()->create();

    config(['app.demo_seed' => true]);
    $this->app->detectEnvironment(fn () => 'production');
    $this->withoutMiddleware(PreventRequestForgery::class);

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'business_name' => 'Changed by visitor',
            'business_email' => 'visitor@example.com',
            'request_prefix' => 'VIS',
            'default_due_days' => 3,
        ])
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch(route('profile.update'), [
            'name' => 'Hijacked Admin',
            'email' => 'hijacked@example.com',
        ])
        ->assertForbidden();
});
