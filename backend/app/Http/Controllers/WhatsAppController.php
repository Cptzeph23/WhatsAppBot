<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsAppController extends Controller
{
    // Step 1: Verify webhook (Meta requirement)
    public function verify(Request $request)
    {
        $verify_token = env('WHATSAPP_VERIFY_TOKEN');

        $mode = $request->get('hub_mode');
        $token = $request->get('hub_verify_token');
        $challenge = $request->get('hub_challenge');

        if ($mode === 'subscribe' && $token === $verify_token) {
            return response($challenge, 200);
        }

        return response('Verification failed', 403);
    }

    // Step 2: Receive message and send auto reply
    public function receive(Request $request)
    {
        $data = $request->all();

        if (!empty($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $message = $data['entry'][0]['changes'][0]['value']['messages'][0];
            $from = $message['from']; // sender phone number

            // send auto reply
            $this->sendMessage($from, "Hello, welcome to Immuno. Enter 1 to continue.");
        }

        return response('EVENT_RECEIVED', 200);
    }

    // Step 3: Send message using Meta Cloud API
    private function sendMessage($to, $message)
    {
        $token = env('WHATSAPP_TOKEN');
        $phone_id = env('WHATSAPP_PHONE_ID');

        Http::withToken($token)
            ->post("https://graph.facebook.com/v20.0/{$phone_id}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);
    }
}

