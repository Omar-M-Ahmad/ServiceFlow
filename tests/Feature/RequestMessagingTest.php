<?php

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\RequestMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('internal notes are visible to staff and admins but hidden from customers', function (): void {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'service_category_id' => $category->id,
    ]);

    $this->actingAs($staff)
        ->post(route('requests.messages.store', $serviceRequest), [
            'body' => 'Secret internal troubleshooting note.',
            'is_internal' => '1',
        ])
        ->assertRedirect();

    $this->actingAs($staff)
        ->post(route('requests.messages.store', $serviceRequest), [
            'body' => 'Public update for the customer.',
            'is_internal' => '0',
        ])
        ->assertRedirect();

    $this->actingAs($customer)
        ->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Public update for the customer.')
        ->assertDontSee('Secret internal troubleshooting note.');

    $this->actingAs($staff)
        ->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Public update for the customer.')
        ->assertSee('Secret internal troubleshooting note.');

    $this->actingAs($admin)
        ->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Secret internal troubleshooting note.');

    Notification::assertSentTo($customer, RequestMessageNotification::class, function (RequestMessageNotification $notification): bool {
        return ! $notification->message->is_internal;
    });
    Notification::assertNotSentTo($customer, RequestMessageNotification::class, function (RequestMessageNotification $notification): bool {
        return $notification->message->is_internal;
    });
});

test('customer cannot submit an internal note', function (): void {
    $customer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $customer->id,
        'service_category_id' => $category->id,
    ]);

    $this->actingAs($customer)
        ->post(route('requests.messages.store', $serviceRequest), [
            'body' => 'Trying to spoof internal note.',
            'is_internal' => '1',
        ])
        ->assertForbidden();
});

test('unauthorized user cannot download attachments belonging to another request', function (): void {
    Storage::fake('local');

    $owner = User::factory()->customer()->create();
    $otherCustomer = User::factory()->customer()->create();
    $category = ServiceCategory::factory()->create();

    $serviceRequest = ServiceRequest::factory()->create([
        'customer_id' => $owner->id,
        'service_category_id' => $category->id,
    ]);

    $file = UploadedFile::fake()->create('contract.pdf', 80, 'application/pdf');
    $this->actingAs($owner)->post(route('requests.attachments.store', $serviceRequest), [
        'attachment' => $file,
    ])->assertRedirect();

    $attachment = $serviceRequest->attachments()->firstOrFail();

    $this->actingAs($owner)
        ->get(route('requests.attachments.download', [$serviceRequest, $attachment]))
        ->assertOk();

    $this->actingAs($otherCustomer)
        ->get(route('requests.attachments.download', [$serviceRequest, $attachment]))
        ->assertForbidden();
});
