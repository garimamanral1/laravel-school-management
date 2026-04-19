<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\User;
use App\Mail\UserRegisteredMail;
use Illuminate\Support\Facades\Mail;



class SendUserWelcomeEmail implements ShouldQueue
{
    use Queueable;
    
    protected $user;
    protected $password;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, $password)
    {
        $this->user =$user;
        $this->password=$password;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)->send(new UserRegisteredMail($this->user, $this->password));

    }
}
