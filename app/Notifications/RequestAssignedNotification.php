<?php

namespace App\Notifications;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ServiceRequest $serviceRequest,
        public User $assignedBy,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'request_assigned',
            'title' => 'Request assigned to you',
            'message' => "{$this->assignedBy->name} assigned {$this->serviceRequest->reference_number} ({$this->serviceRequest->title}) to you.",
            'request_id' => $this->serviceRequest->id,
            'reference_number' => $this->serviceRequest->reference_number,
            'url' => route('requests.show', $this->serviceRequest),
        ];
    }
}
