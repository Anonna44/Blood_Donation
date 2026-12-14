<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * One notification shape for the whole workflow (database channel).
 * Keeping a single class means the bell list always renders the same way.
 */
class WorkflowNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public ?int $requestId = null,
        public string $type = 'info',
        public string $icon = 'fa-bell',
        public ?string $url = null,
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title'      => $this->title,
            'message'    => $this->message,
            'request_id' => $this->requestId,
            'type'       => $this->type,
            'icon'       => $this->icon,
            'url'        => $this->url,
        ];
    }
}
