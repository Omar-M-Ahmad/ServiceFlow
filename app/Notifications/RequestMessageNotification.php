<?php

namespace App\Notifications;

use App\Models\RequestMessage;
use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class RequestMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ServiceRequest $serviceRequest,
        public RequestMessage $message,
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
        $author = $this->message->user?->name ?? 'Someone';
        $title = $this->message->is_internal
            ? 'New internal note'
            : 'New message on request';

        return [
            'type' => $this->message->is_internal ? 'internal_note_added' : 'message_added',
            'title' => $title,
            'message' => "{$author} on {$this->serviceRequest->reference_number}: ".Str::limit($this->message->body, 90),
            'request_id' => $this->serviceRequest->id,
            'reference_number' => $this->serviceRequest->reference_number,
            'url' => route('requests.show', $this->serviceRequest),
        ];
    }
}
