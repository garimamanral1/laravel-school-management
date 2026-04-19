<?php

namespace App\Jobs;

use App\Mail\UserWelcomeMail;
use App\Mail\UserUpdatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendUserEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $password;
    public $isUpdate;
    public $emailChanged;

    /**
     * Create a new job instance.
     */
    public function __construct($user, $password = null, $isUpdate = false, $emailChanged = false)
    {
        $this->user = $user;
        $this->password = $password;
        $this->isUpdate = $isUpdate;
        $this->emailChanged = $emailChanged;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->isUpdate) {
            // Send updated account email
            Mail::to($this->user->email)
                ->send(new UserUpdatedMail($this->user, $this->password, $this->emailChanged));
        } else {
            // Send welcome email
            Mail::to($this->user->email)
                ->send(new UserWelcomeMail($this->user, $this->password));
        }
    }
}