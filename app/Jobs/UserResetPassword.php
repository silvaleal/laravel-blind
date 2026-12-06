<?php

namespace App\Jobs;

use App\Mail\MailableResetPassword;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Log;
use Mail;
use Str;

class UserResetPassword implements ShouldQueue
{
    use Queueable;

    
    public function __construct(protected User $user)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token = Str::uuid();

        DB::table(config('blind.table_reset_password'))->updateOrInsert(
            ["email"=>$this->user->email],
            ["token"=>$token,
            "created_at"=>now()]
            );

        Mail::to($this->user->email)->send(new MailableResetPassword($token));
    }
}
