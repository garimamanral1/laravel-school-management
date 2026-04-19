<?php

namespace App\Jobs;

use App\Mail\InvoiceMail;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Storage;


class SendInvoiceMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $filePath;
    public $email;
    public $invoiceNo;

    public $tries = 3;
    public $timeout = 60;
    /**
     * Create a new job instance.
     */
    public function __construct($filePath, $email, $invoiceNo)
    {
        $this->filePath = $filePath;
        $this->email = $email;
        $this->invoiceNo = $invoiceNo;
    }

    /**
     * Execute the job.
     */
   public function handle(): void
    {
        //  Check file exists before sending
        if (!Storage::exists($this->filePath)) {
            \Log::error('PDF Missing', ['path' => $this->filePath]);
            return;
        }

        Mail::to($this->email)
            ->send(new InvoiceMail($this->filePath, $this->invoiceNo));

        //  Optional: delete after sending
        Storage::delete($this->filePath);
    }

    /**
     * Handle failed job
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error('Invoice Mail Failed', [
            'email' => $this->email,
            'invoice' => $this->invoiceNo,
            'error' => $exception->getMessage(),
        ]);
    }
}