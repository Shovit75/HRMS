<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Notification;

class NotificationBell extends Component
{
    public int $unreadCount;
    public $unread_notifications;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->unreadCount = Notification::getUnreadCount();
        $this->unread_notifications = Notification::getLatestUnread();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.notification-bell');
    }
}
