<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $filePath;
    public $invoiceNo;

    public function __construct($filePath, $invoiceNo)
    {
        $this->filePath = $filePath;
        $this->invoiceNo = $invoiceNo;
    }
    /**
     * Email subject
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Invoice - ' . $this->invoiceNo,
        );
    }


    /**
     * Email body (view)
     */
     public function content(): Content
    {
        return new Content(
            view: 'admin.center-admin.emails.invoice',
            with: [
                'invoiceNo' => $this->invoiceNo,
            ],
        );
    }

    /**
     * Attach PDF here
     */
     public function attachments(): array
    {
        return [
            Attachment::fromPath(
                Storage::path($this->filePath) // 
            )->as('Invoice_' . $this->invoiceNo . '.pdf')
             ->withMime('application/pdf'),
        ];
    }
}