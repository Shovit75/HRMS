<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\MailtrapWebhookController;
use Illuminate\Http\Request;
use App\Models\EmailLog;

class TestWebhook extends Command
{
    protected $signature = 'webhook:test {message_id} {event=delivery}';
    
    protected $description = 'Test webhook processing locally';

    public function handle()
    {
        $messageId = $this->argument('message_id');
        $eventType = $this->argument('event');
        
        // If no message_id provided, get the latest from database
        if (!$messageId) {
            $this->info("No message_id provided in the command.");
            return;
        }
        
        // Verify the message exists
        $emailLog = EmailLog::where('message_id', $messageId)->first();
        if (!$emailLog) {
            $this->error("Email log with message_id '{$messageId}' not found!");
            return;
        }
        
        $this->info("Testing '{$eventType}' event for message: {$messageId}");
        $this->info("Current status: {$emailLog->status}");
        
        // Create test webhook data
        $controller = new MailtrapWebhookController();
        $testData = [
            'events' => [
                [
                    'event' => $eventType,
                    'message_id' => $messageId,
                    'email' => 'test@example.com',
                    'sending_stream' => 'transactional',
                    'sending_domain_name' => 'localhost',
                    'timestamp' => time(),
                    'event_id' => (string) \Illuminate\Support\Str::uuid()
                ]
            ]
        ];
        
        $request = Request::create('/webhooks/mailtrap', 'POST', $testData);
        $request->headers->set('User-Agent', 'Mailtrap Test Webhook');
        
        $response = $controller->handle($request);
        
        $this->info('Webhook processed: ' . $response->getContent());
        
        // Show the updated record
        $updatedLog = EmailLog::where('message_id', $messageId)->first();
        $this->info("Updated status: {$updatedLog->status}");
        
        return;
    }
}