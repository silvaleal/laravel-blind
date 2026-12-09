<?php

namespace App\Jobs;

use App\Mail\MailableEmailConfirmation;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Mail;

class UserEmailConfirmation implements ShouldQueue
{
    use Queueable;

    public function __construct(protected User $user)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)->send(new MailableEmailConfirmation());
    }
}
