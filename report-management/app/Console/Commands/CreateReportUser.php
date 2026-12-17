<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

#[Signature('report:create-user {name?} {email?} {role?}')]
#[Description('Create a user account for the report management system')]
class CreateReportUser extends Command
{
    public function handle(): int
    {
        $name = $this->argument('name') ?? $this->ask('Full name');
        $email = $this->argument('email') ?? $this->ask('Email address');
        $role = $this->argument('role') ?? $this->choice(
            'Account role',
            ['submitter', 'reviewer', 'admin'],
            'submitter'
        );

        $validator = Validator::make(
            compact('name', 'email', 'role'),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', 'in:submitter,reviewer,admin'],
            ]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');

        if (strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->error('Passwords must match and contain at least 12 characters.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        $this->info("Created {$role} account for {$email}.");

        return self::SUCCESS;
    }
}
