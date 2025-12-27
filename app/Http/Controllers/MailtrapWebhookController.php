<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmailLog;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class MailtrapWebhookController extends Controller
{
    public function handle(Request $request)
    {
        if (!$this->verifyWebhook($request)) {
            throw new UnauthorizedHttpException('Invalid webhook request');
        }

        // Process events
        $events = $request->input('events', []);
        
        foreach ($events as $event) {
            $this->processEvent($event);
        }

        return response()->json(['status' => 'success'], 200);
    }

    protected function verifyWebhook(Request $request)
    {
        // Method 1: Check User-Agent (Mailtrap uses specific user agent)
        $userAgent = $request->userAgent();
        if (!str_contains($userAgent, 'Mailtrap')) {
            return false;
        }

        // Method 2: Verify the request structure
        if (!$request->has('events') || !is_array($request->input('events'))) {
            return false;
        }

        // Method 3: Check for required fields in events
        $events = $request->input('events', []);
        foreach ($events as $event) {
            if (!isset($event['event']) || !isset($event['message_id'])) {
                return false;
            }
        }

        // Method 4: Optional - IP whitelist (if Mailtrap provides static IPs)
        // $allowedIps = ['52.xx.xx.xx', '34.xx.xx.xx']; // Add Mailtrap IPs
        // if (!in_array($request->ip(), $allowedIps)) {
        //     return false;
        // }

        return true;
    }

    protected function processEvent(array $event)
    {
        $messageId = $event['message_id'] ?? null;
        
        if (!$messageId) {
            return;
        }

        // Find the email log by message_id
        $emailLog = EmailLog::where('message_id', $messageId)->first();
        
        if (!$emailLog) {
            return;
        }

        // Update the email log with webhook data
        $emailLog->update([
            'status' => $event['event'] ?? null,
            'recipent_email' => $event['email'] ?? null,
            'sending_stream' => $event['sending_stream'] ?? null,
            'sending_domain' => $event['sending_domain_name'] ?? null,
            'event_timestamp' => isset($event['timestamp']) ? date('Y-m-d H:i:s', $event['timestamp']) : null,
            'event_id' => $event['event_id'] ?? null,
        ]);

    }
}