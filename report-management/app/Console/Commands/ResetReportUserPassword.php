<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('report:reset-password {email}')]
#[Description('Reset an account password using secure local prompts')]
class ResetReportUserPassword extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('No account was found for that email address.');

            return self::FAILURE;
        }

        $password = $this->secret('New password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm new password');

        if (
            ! is_string($password)
            || strlen($password) < 12
            || ! is_string($confirmation)
            || ! hash_equals($password, $confirmation)
        ) {
            $this->error('Passwords must match and contain at least 12 characters.');

            return self::FAILURE;
        }

        $user->password = $password;
        $user->save();

        $this->info('Password reset successfully. You can now sign in.');

        return self::SUCCESS;
    }
}
