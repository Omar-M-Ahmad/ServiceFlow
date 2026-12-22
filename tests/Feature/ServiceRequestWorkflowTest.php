<?php

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\RequestAssignedNotification;
use App\Notifications\RequestCreatedNotification;
use App\Notifications\RequestStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('customer can submit a service request with attachment and notifies admins', function (): void {
    Storage::fake('local');
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $file = UploadedFile::fake()->create('brief.pdf', 120, 'application/pdf');

    $response = $this->actingAs($customer)->post(route('requests.store'), [
        'title' => 'Build customer onboarding checklist',
        'description' => 'Please add an interactive onboarding checklist with progress tracking.',
        'service_category_id' => $category->id,
        'priority' => RequestPriority::High->value,
        'due_date' => today()->addDays(5)->toDateString(),
        'attachments' => [$file],
    ]);

    $serviceRequest = ServiceRequest::query()->firstOrFail();

    $response->assertRedirect(route('requests.show', $serviceRequest));
    expect($serviceRequest->reference_number)->toStartWith('SF-'.now()->format('Y').'-');
    expect($serviceRequest->customer_id)->toBe($customer->id);
    expect($serviceRequest->status)->toBe(RequestStatus::New);
    expect($serviceRequest->attachments)->toHaveCount(1);
    expect($serviceRequest->activityLogs()->where('event', 'created')->exists())->toBeTrue();

    Storage::disk('local')->assertExists($serviceRequest->attachments->first()->path);
    Notification::assertSentTo($admin, RequestCreatedNotification::class);
});

test('request creation validates required fields and rejects inactive categories', function (): void {
    $customer = User::factory()->customer()->create();
    $inactiveCategory = ServiceCategory::factory()->inactive()->create();

    $this->actingAs($customer)
        ->post(route('requests.store'), [
            'title' => '',
            'description' => 'short',
            'service_category_id' => $inactiveCategory->id,
            'priority' => 'invalid',
        ])
        ->assertSessionHasErrors(['title', 'description', 'service_category_id', 'priority']);
});

test('admin can assign a request and staff receives notification', function (): void {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'service_category_id' => $category->id,
        'assigned_to' => null,
    ]);

    $this->actingAs($admin)
        ->patch(route('requests.assign', $serviceRequest), [
            'assigned_to' => $staff->id,
        ])
        ->assertRedirect();

    expect($serviceRequest->fresh()->assigned_to)->toBe($staff->id);
    expect($serviceRequest->activityLogs()->where('event', 'assigned')->exists())->toBeTrue();
    Notification::assertSentTo($staff, RequestAssignedNotification::class);
});

test('assigned staff can transition request status to completed and sets completed_at', function (): void {
    Notification::fake();

    $staff = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'service_category_id' => $category->id,
        'status' => RequestStatus::InProgress,
        'completed_at' => null,
    ]);

    $this->actingAs($staff)
        ->patch(route('requests.status', $serviceRequest), [
            'status' => RequestStatus::Completed->value,
        ])
        ->assertRedirect();

    $serviceRequest->refresh();
    expect($serviceRequest->status)->toBe(RequestStatus::Completed);
    expect($serviceRequest->completed_at)->not->toBeNull();
    expect($serviceRequest->activityLogs()->where('event', 'completed')->exists())->toBeTrue();

    Notification::assertSentTo($customer, RequestStatusChangedNotification::class);
});

test('filtering and searching requests works accurately', function (): void {
    $admin = User::factory()->admin()->create();
    $categoryA = ServiceCategory::factory()->create(['name' => 'Web Dev']);
    $categoryB = ServiceCategory::factory()->create(['name' => 'IT Support']);

    ServiceRequest::factory()->create([
        'title' => 'Stripe webhook fix',
        'service_category_id' => $categoryA->id,
        'status' => RequestStatus::InProgress,
        'priority' => RequestPriority::Urgent,
    ]);

    ServiceRequest::factory()->create([
        'title' => 'Email password reset',
        'service_category_id' => $categoryB->id,
        'status' => RequestStatus::Completed,
        'priority' => RequestPriority::Low,
    ]);

    $this->actingAs($admin)
        ->get(route('requests.index', ['search' => 'Stripe', 'status' => 'in_progress']))
        ->assertOk()
        ->assertSee('Stripe webhook fix')
        ->assertDontSee('Email password reset');
});
