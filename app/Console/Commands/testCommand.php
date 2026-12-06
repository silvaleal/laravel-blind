<?php

namespace App\Console\Commands;

use App\Jobs\UserChangeEmail;
use App\Jobs\UserResetPassword;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:test-command')]
#[Description('Command description')]
class testCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::find(1);

        // UserResetPassword::dispatch($user);

        UserChangeEmail::dispatch($user, 'me@silvaleal.dev');
    }
}
