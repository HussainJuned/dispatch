<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Creates an admin account, or resets an existing account's password and makes it an admin.
 * The password is generated here and printed once, so it only ever appears in this terminal.
 * Admin accounts survive the demo's nightly reset (see ResetDemo).
 */
class MakeAdmin extends Command
{
    protected $signature = 'dispatch:make-admin {email} {--name= : Name shown as the byline (default: from the email)}';

    protected $description = 'Create an admin account (or reset its password) with a generated password';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->error('That is not an email address.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $password = Str::password(20);
        $user->forceFill([
            'name' => $this->option('name') ?: ($user->name ?? Str::headline(Str::before($email, '@'))),
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->info(($user->wasRecentlyCreated ? 'Admin created' : 'Password reset, role set to admin').": {$email}");
        $this->line("Password: {$password}");
        $this->warn('Save it in your password manager now; it is not shown again. Change it under Settings → Password.');

        return self::SUCCESS;
    }
}
