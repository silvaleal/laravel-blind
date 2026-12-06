<?php

namespace App\Jobs;

use App\Mail\MailableChangeEmail;
use App\Models\User;
use DB;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Mail;
use Str;

class UserChangeEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(protected User $user, protected string $newEmail){}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token = Str::uuid();

        DB::table(config('blind.table_change_email'))->updateOrInsert(
            ['email'=>$this->user->email],
            ['token'=>$token, 'created_at'=>now(), 'target_email'=>$this->newEmail]
        );

        Mail::to($this->newEmail)->send(new MailableChangeEmail($token));

    }
}
