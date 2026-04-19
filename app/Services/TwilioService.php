<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class TwilioService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
        $this->from = env('TWILIO_FROM');
    }

    /**
     * Send OTP using a Blade template
     *
     * @param string $mobile  Mobile number (with or without +91)
     * @param int|string $otp  OTP code
     * @param string $name  Recipient name
     * @param int $expiry  OTP expiration in minutes
     * @return array
     */
    public function sendOtp($mobile, $otp, $name, $expiry = 5)
    {
        // Ensure mobile has +91 for India
        if (!str_starts_with($mobile, '+')) {
            $mobile = '+91' . $mobile;
        }

        // Render Blade template
        $message = view('sms.otp', [
            'name' => $name,
            'otp' => $otp,
            'expiry' => $expiry,
            'app_name' => config('app.name')
        ])->render();

        Log::info("Twilio OTP: Sending message", ['to' => $mobile, 'body' => $message]);

        try {
            $sms = $this->client->messages->create($mobile, [
                'from' => $this->from,
                'body' => $message
            ]);

            Log::info("Twilio OTP: Message sent successfully", [
                'sid' => $sms->sid,
                'to' => $mobile
            ]);

            return [
                'status' => 'success',
                'sid' => $sms->sid,
                'to' => $mobile,
                'message' => $message
            ];

        } catch (\Exception $e) {
            Log::error("Twilio OTP Error: " . $e->getMessage(), ['to' => $mobile]);

            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }
}