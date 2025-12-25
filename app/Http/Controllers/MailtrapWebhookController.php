<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class MailtrapWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info($request->all());
        // Verify the webhook is actually from Mailtrap
        // if (!$this->verifyMailtrapSignature($request)) {
        //     Log::warning('Invalid Mailtrap webhook signature', [
        //         'ip' => $request->ip(),
        //         'signature' => $request->header('Signature')
        //     ]);
        //     abort(401, 'Invalid signature');
        // }

        // // Process events...
        // $events = $request->input('events', []);
        
        // foreach ($events as $event) {
        //     // Your event handling logic
        // }

        // return response()->json(['status' => 'success'], 200);
    }

    private function verifyMailtrapSignature(Request $request): bool
    {
        // $signature = $request->header('Signature');
        // $webhookSecret = config('services.mailtrap.webhook_secret');

        // if (!$signature || !$webhookSecret) {
        //     return false;
        // }

        // // Mailtrap uses HMAC-SHA256 signature
        // $payload = $request->getContent();
        // $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);

        // return hash_equals($expectedSignature, $signature);
    }
}