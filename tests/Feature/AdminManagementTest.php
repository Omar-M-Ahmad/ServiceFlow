<?php

use App\Enums\RequestStatus;
use App\Models\OrganizationSetting;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can manage service categories and cannot delete categories in use', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Cloud Operations',
        'description' => 'Infrastructure and uptime support',
        'color' => 'blue',
        'is_active' => '1',
        'sort_order' => 1,
    ])->assertRedirect(route('admin.categories.index'));

    $category = ServiceCategory::query()->where('name', 'Cloud Operations')->firstOrFail();

    ServiceRequest::factory()->create([
        'service_category_id' => $category->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertSessionHas('error');

    expect(ServiceCategory::query()->whereKey($category->id)->exists())->toBeTrue();
});

test('admin can view customer directory, customer history, and staff workload', function (): void {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create(['name' => 'Jordan Engineer']);
    $customer = User::factory()->customer()->create(['name' => 'Morgan Client', 'company' => 'Acme Corp']);
    $category = ServiceCategory::factory()->create();

    ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'service_category_id' => $category->id,
        'title' => 'Acme homepage redesign',
        'status' => RequestStatus::Completed,
        'completed_at' => now()->subDay(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.customers.index'))
        ->assertOk()
        ->assertSee('Morgan Client')
        ->assertSee('Acme Corp');

    $this->actingAs($admin)
        ->get(route('admin.customers.show', $customer))
        ->assertOk()
        ->assertSee('Acme homepage redesign');

    $this->actingAs($admin)
        ->get(route('admin.staff.index'))
        ->assertOk()
        ->assertSee('Jordan Engineer');

    $this->actingAs($admin)
        ->get(route('admin.analytics', ['days' => 30]))
        ->assertOk()
        ->assertSee('Jordan Engineer')
        ->assertSee('100%');
});

test('admin can update organization settings', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->put(route('admin.settings.update'), [
        'business_name' => 'Acme Services',
        'business_email' => 'help@acme.test',
        'business_phone' => '555-1234',
        'request_prefix' => 'acm',
        'default_due_days' => 7,
        'allow_customer_registration' => '1',
    ])->assertRedirect();

    $settings = OrganizationSetting::current()->fresh();
    expect($settings->business_name)->toBe('Acme Services');
    expect($settings->request_prefix)->toBe('ACM');
    expect($settings->default_due_days)->toBe(7);
});
