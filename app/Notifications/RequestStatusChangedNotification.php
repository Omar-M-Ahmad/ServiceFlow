<?php

namespace App\Notifications;

use App\Enums\RequestStatus;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ServiceRequest $serviceRequest,
        public RequestStatus $previousStatus,
        public RequestStatus $newStatus,
        public User $changedBy,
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
        $title = $this->newStatus === RequestStatus::Completed
            ? 'Request completed'
            : 'Request status updated';

        return [
            'type' => $this->newStatus === RequestStatus::Completed ? 'request_completed' : 'status_changed',
            'title' => $title,
            'message' => "{$this->serviceRequest->reference_number} moved from {$this->previousStatus->label()} to {$this->newStatus->label()}.",
            'request_id' => $this->serviceRequest->id,
            'reference_number' => $this->serviceRequest->reference_number,
            'url' => route('requests.show', $this->serviceRequest),
        ];
    }
}
