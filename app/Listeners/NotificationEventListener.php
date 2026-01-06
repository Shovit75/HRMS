<?php

namespace App\Listeners;

use App\Events\NotificationEvent;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotificationEventListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(NotificationEvent $event): void
    {
        Notification::create([
            'user_id' => $event->userId,
            'type' => $event->type,
            'title' => $event->title,
            'message' => $event->message,
            'is_read' => false,
        ]);
    }
}
