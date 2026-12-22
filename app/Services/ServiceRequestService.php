<?php

namespace App\Services;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Models\OrganizationSetting;
use App\Models\RequestAttachment;
use App\Models\RequestMessage;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\RequestAssignedNotification;
use App\Notifications\RequestCreatedNotification;
use App\Notifications\RequestMessageNotification;
use App\Notifications\RequestStatusChangedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ServiceRequestService
{
    /**
     * Create a new service request along with optional attachments, activity log, and notifications.
     *
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $attachments
     */
    public function create(array $data, User $actor, array $attachments = []): ServiceRequest
    {
        return DB::transaction(function () use ($data, $actor, $attachments): ServiceRequest {
            $settings = OrganizationSetting::current();
            $customerId = $actor->isAdmin() && ! empty($data['customer_id'])
                ? (int) $data['customer_id']
                : $actor->id;

            $assignedTo = $actor->isAdmin() && ! empty($data['assigned_to'])
                ? (int) $data['assigned_to']
                : null;

            $status = $actor->isAdmin() && ! empty($data['status'])
                ? RequestStatus::from((string) $data['status'])
                : RequestStatus::New;

            $dueDate = $data['due_date'] ?? now()->addDays($settings->default_due_days)->toDateString();

            $serviceRequest = ServiceRequest::query()->create([
                'reference_number' => $this->generateReferenceNumber($settings->request_prefix),
                'title' => (string) $data['title'],
                'description' => (string) $data['description'],
                'service_category_id' => (int) $data['service_category_id'],
                'customer_id' => $customerId,
                'assigned_to' => $assignedTo,
                'status' => $status,
                'priority' => RequestPriority::from((string) ($data['priority'] ?? RequestPriority::Normal->value)),
                'due_date' => $dueDate,
                'completed_at' => $status === RequestStatus::Completed ? now() : null,
            ]);

            $this->logActivity(
                $serviceRequest,
                $actor,
                'created',
                "Request {$serviceRequest->reference_number} was created.",
                ['priority' => $serviceRequest->priority->value, 'status' => $serviceRequest->status->value],
            );

            foreach ($attachments as $file) {
                $this->storeAttachment($serviceRequest, $file, $actor);
            }

            $adminsToNotify = User::query()
                ->admins()
                ->active()
                ->whereKeyNot($actor->id)
                ->get();

            if ($adminsToNotify->isNotEmpty()) {
                Notification::send($adminsToNotify, new RequestCreatedNotification($serviceRequest));
            }

            if ($assignedTo !== null && $assignedTo !== $actor->id) {
                $assignee = User::query()->find($assignedTo);

                if ($assignee) {
                    $this->logActivity(
                        $serviceRequest,
                        $actor,
                        'assigned',
                        "Assigned to {$assignee->name}.",
                        ['assigned_to' => $assignee->id, 'assignee_name' => $assignee->name],
                    );
                    $assignee->notify(new RequestAssignedNotification($serviceRequest, $actor));
                }
            }

            return $serviceRequest;
        });
    }

    /**
     * Update an existing service request's editable fields and log meaningful changes.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(ServiceRequest $serviceRequest, array $data, User $actor): ServiceRequest
    {
        return DB::transaction(function () use ($serviceRequest, $data, $actor): ServiceRequest {
            $oldPriority = $serviceRequest->priority;
            $oldStatus = $serviceRequest->status;
            $oldAssigneeId = $serviceRequest->assigned_to;

            $attributes = [
                'title' => (string) $data['title'],
                'description' => (string) $data['description'],
                'service_category_id' => (int) $data['service_category_id'],
            ];

            if (array_key_exists('priority', $data) && $data['priority'] !== null) {
                $attributes['priority'] = RequestPriority::from((string) $data['priority']);
            }

            if (array_key_exists('due_date', $data)) {
                $attributes['due_date'] = $data['due_date'] ?: null;
            }

            if ($actor->isAdmin() && array_key_exists('assigned_to', $data)) {
                $attributes['assigned_to'] = $data['assigned_to'] ? (int) $data['assigned_to'] : null;
            }

            if ($actor->isAgent() && array_key_exists('status', $data) && $data['status'] !== null) {
                $newStatus = RequestStatus::from((string) $data['status']);
                $attributes['status'] = $newStatus;
                $attributes['completed_at'] = $this->resolveCompletedAt($oldStatus, $newStatus, $serviceRequest->completed_at);
            }

            $serviceRequest->fill($attributes);
            $dirtyKeys = array_keys($serviceRequest->getDirty());
            $serviceRequest->save();

            if (isset($attributes['priority']) && $oldPriority !== $serviceRequest->priority) {
                $this->logActivity(
                    $serviceRequest,
                    $actor,
                    'priority_changed',
                    "Priority changed from {$oldPriority->label()} to {$serviceRequest->priority->label()}.",
                    ['from' => $oldPriority->value, 'to' => $serviceRequest->priority->value],
                );
            }

            if (array_key_exists('assigned_to', $attributes) && $oldAssigneeId !== $serviceRequest->assigned_to) {
                $this->handleAssignmentChange($serviceRequest, $actor, $oldAssigneeId);
            }

            if (isset($attributes['status']) && $oldStatus !== $serviceRequest->status) {
                $this->handleStatusChange($serviceRequest, $actor, $oldStatus, $serviceRequest->status);
            }

            $generalKeys = array_intersect($dirtyKeys, ['title', 'description', 'service_category_id', 'due_date']);
            if ($generalKeys !== []) {
                $this->logActivity(
                    $serviceRequest,
                    $actor,
                    'updated',
                    'Request details were updated.',
                    ['fields' => array_values($generalKeys)],
                );
            }

            return $serviceRequest->refresh();
        });
    }

    /**
     * Assign (or unassign) a staff member or admin to the request.
     */
    public function assign(ServiceRequest $serviceRequest, ?int $assigneeId, User $actor): ServiceRequest
    {
        return DB::transaction(function () use ($serviceRequest, $assigneeId, $actor): ServiceRequest {
            $oldAssigneeId = $serviceRequest->assigned_to;

            if ($oldAssigneeId === $assigneeId) {
                return $serviceRequest;
            }

            $serviceRequest->update(['assigned_to' => $assigneeId]);
            $this->handleAssignmentChange($serviceRequest, $actor, $oldAssigneeId);

            return $serviceRequest->refresh();
        });
    }

    /**
     * Update the request status and record activity & notifications.
     */
    public function updateStatus(ServiceRequest $serviceRequest, RequestStatus $newStatus, User $actor): ServiceRequest
    {
        return DB::transaction(function () use ($serviceRequest, $newStatus, $actor): ServiceRequest {
            $oldStatus = $serviceRequest->status;

            if ($oldStatus === $newStatus) {
                return $serviceRequest;
            }

            $serviceRequest->update([
                'status' => $newStatus,
                'completed_at' => $this->resolveCompletedAt($oldStatus, $newStatus, $serviceRequest->completed_at),
            ]);

            $this->handleStatusChange($serviceRequest, $actor, $oldStatus, $newStatus);

            return $serviceRequest->refresh();
        });
    }

    /**
     * Add a customer-visible reply or internal staff note with optional attachments.
     *
     * @param  list<UploadedFile>  $attachments
     */
    public function addMessage(
        ServiceRequest $serviceRequest,
        User $author,
        string $body,
        bool $isInternal = false,
        array $attachments = [],
    ): RequestMessage {
        return DB::transaction(function () use ($serviceRequest, $author, $body, $isInternal, $attachments): RequestMessage {
            $isInternalAllowed = $isInternal && $author->isAgent();

            $message = $serviceRequest->messages()->create([
                'user_id' => $author->id,
                'body' => $body,
                'is_internal' => $isInternalAllowed,
            ]);

            foreach ($attachments as $file) {
                $this->storeAttachment($serviceRequest, $file, $author, $message);
            }

            $this->logActivity(
                $serviceRequest,
                $author,
                $isInternalAllowed ? 'internal_note_added' : 'message_added',
                $isInternalAllowed
                    ? "{$author->name} added an internal note."
                    : "{$author->name} posted a reply.",
            );

            $serviceRequest->touch();
            $message->setRelation('user', $author);

            $this->notifyMessageRecipients($serviceRequest, $message, $author);

            return $message;
        });
    }

    /**
     * Store a private attachment for a request (and optional message).
     */
    public function storeAttachment(
        ServiceRequest $serviceRequest,
        UploadedFile $file,
        User $uploader,
        ?RequestMessage $message = null,
    ): RequestAttachment {
        $path = $file->store("request-attachments/{$serviceRequest->id}", 'local');

        $attachment = $serviceRequest->attachments()->create([
            'request_message_id' => $message?->id,
            'user_id' => $uploader->id,
            'original_name' => $file->getClientOriginalName(),
            'path' => (string) $path,
            'disk' => 'local',
            'mime_type' => (string) ($file->getMimeType() ?? 'application/octet-stream'),
            'size' => (int) ($file->getSize() ?? 0),
        ]);

        if ($message === null) {
            $this->logActivity(
                $serviceRequest,
                $uploader,
                'attachment_added',
                "Uploaded attachment: {$attachment->original_name}.",
            );
        }

        return $attachment;
    }

    /**
     * Record an activity log entry for a service request.
     *
     * @param  array<string, mixed>|null  $properties
     */
    public function logActivity(
        ServiceRequest $serviceRequest,
        ?User $actor,
        string $event,
        string $description,
        ?array $properties = null,
    ): void {
        $serviceRequest->activityLogs()->create([
            'user_id' => $actor?->id,
            'event' => $event,
            'description' => $description,
            'properties' => $properties,
            'created_at' => now(),
        ]);
    }

    /**
     * Generate the next unique reference number (e.g., SF-2026-0001).
     */
    private function generateReferenceNumber(string $prefix): string
    {
        $cleanPrefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $prefix) ?: 'SF');
        $year = now()->format('Y');
        $base = "{$cleanPrefix}-{$year}-";

        $lastReference = ServiceRequest::query()
            ->where('reference_number', 'like', "{$base}%")
            ->orderByDesc('id')
            ->value('reference_number');

        $nextNumber = 1;

        if (is_string($lastReference)) {
            $suffix = substr($lastReference, strlen($base));
            if (ctype_digit($suffix)) {
                $nextNumber = ((int) $suffix) + 1;
            }
        }

        do {
            $candidate = $base.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (ServiceRequest::query()->where('reference_number', $candidate)->exists());

        return $candidate;
    }

    private function resolveCompletedAt(
        RequestStatus $oldStatus,
        RequestStatus $newStatus,
        mixed $currentCompletedAt,
    ): mixed {
        if ($newStatus === RequestStatus::Completed) {
            return $oldStatus === RequestStatus::Completed && $currentCompletedAt !== null
                ? $currentCompletedAt
                : now();
        }

        return null;
    }

    private function handleAssignmentChange(ServiceRequest $serviceRequest, User $actor, ?int $oldAssigneeId): void
    {
        $newAssignee = $serviceRequest->assigned_to
            ? User::query()->find($serviceRequest->assigned_to)
            : null;

        $description = $newAssignee
            ? "Assigned to {$newAssignee->name}."
            : 'Assignee removed.';

        $this->logActivity(
            $serviceRequest,
            $actor,
            'assigned',
            $description,
            [
                'from' => $oldAssigneeId,
                'to' => $serviceRequest->assigned_to,
                'assignee_name' => $newAssignee?->name,
            ],
        );

        if ($newAssignee && $newAssignee->id !== $actor->id) {
            $newAssignee->notify(new RequestAssignedNotification($serviceRequest, $actor));
        }
    }

    private function handleStatusChange(
        ServiceRequest $serviceRequest,
        User $actor,
        RequestStatus $oldStatus,
        RequestStatus $newStatus,
    ): void {
        $event = match ($newStatus) {
            RequestStatus::Completed => 'completed',
            RequestStatus::Cancelled => 'cancelled',
            default => 'status_changed',
        };

        $this->logActivity(
            $serviceRequest,
            $actor,
            $event,
            "Status changed from {$oldStatus->label()} to {$newStatus->label()}.",
            ['from' => $oldStatus->value, 'to' => $newStatus->value],
        );

        $recipients = collect();

        if ($serviceRequest->customer && $serviceRequest->customer->id !== $actor->id) {
            $recipients->push($serviceRequest->customer);
        }

        if ($serviceRequest->assignee && $serviceRequest->assignee->id !== $actor->id) {
            $recipients->push($serviceRequest->assignee);
        }

        $recipients = $recipients->unique('id');

        if ($recipients->isNotEmpty()) {
            Notification::send(
                $recipients,
                new RequestStatusChangedNotification($serviceRequest, $oldStatus, $newStatus, $actor),
            );
        }
    }

    private function notifyMessageRecipients(ServiceRequest $serviceRequest, RequestMessage $message, User $author): void
    {
        $recipients = collect();

        if ($message->is_internal) {
            if ($serviceRequest->assignee && $serviceRequest->assignee->id !== $author->id) {
                $recipients->push($serviceRequest->assignee);
            }

            $admins = User::query()->admins()->active()->whereKeyNot($author->id)->get();
            $recipients = $recipients->merge($admins);
        } else {
            if ($author->isCustomer()) {
                if ($serviceRequest->assignee) {
                    $recipients->push($serviceRequest->assignee);
                }

                $admins = User::query()->admins()->active()->get();
                $recipients = $recipients->merge($admins);
            } else {
                if ($serviceRequest->customer) {
                    $recipients->push($serviceRequest->customer);
                }

                if ($serviceRequest->assignee && $serviceRequest->assignee->id !== $author->id) {
                    $recipients->push($serviceRequest->assignee);
                }
            }
        }

        $recipients = $recipients->reject(fn (User $user): bool => $user->id === $author->id)->unique('id');

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new RequestMessageNotification($serviceRequest, $message));
        }
    }
}
