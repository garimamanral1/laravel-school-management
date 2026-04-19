<?php

namespace App\Jobs;

use App\Services\MSG91Service;
use App\Services\TwilioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendOtpJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $mobile;
    protected $otp;
    protected $name;
    protected $expiry;

    public function __construct($mobile, $otp, $name, $expiry = 5)
    {
        $this->mobile = $mobile;
        $this->otp = $otp;
        $this->name = $name;
        $this->expiry = $expiry;
    }

    public function handle(TwilioService $twilio)
    {
        try {
            $response = $twilio->sendOtp(
                $this->mobile,
                $this->otp,
                $this->name,
                $this->expiry
            );

            if ($response['status'] === 'error') {
                Log::error("SendOtpJob failed", [
                    'mobile' => $this->mobile,
                    'message' => $response['message']
                ]);
            }
        } catch (\Exception $e) {
            Log::error("SendOtpJob exception: " . $e->getMessage(), [
                'mobile' => $this->mobile
            ]);
        }
    }
}


