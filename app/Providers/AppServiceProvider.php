<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Mail\Events\MessageSent;
use App\Models\EmailLog;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    
    public function boot(): void
    {
        // Listen for sent emails
        Event::listen(MessageSent::class, function (MessageSent $event) {
            $messageId = $event->sent->getMessageId();
            $subject = $event->message->getSubject();

            // Remove in production
            if ($messageId === 'queued') {
                $messageId = (string) \Illuminate\Support\Str::uuid();
            }
            
            // Store in database
            EmailLog::create([
                'message_id' => $messageId,
                'status' => 'pending',
                'subject' => $subject,
                'recipent_email' => null,
                'sending_domain' => null,
                'sending_stream' => null,
                'event_timestamp' => null,
                'event_id' => null
            ]);
        });
    }
}
