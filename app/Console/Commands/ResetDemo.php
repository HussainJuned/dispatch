<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Puts the demo paper back as it was: a fresh database with the demo articles, and no photos
 * other than theirs. Runs every night while the demo is on (routes/console.php), so whatever
 * visitors write with the shared account is gone by morning. Everyone is signed out.
 */
class ResetDemo extends Command
{
    protected $signature = 'dispatch:reset-demo {--force : Run even when DISPATCH_DEMO is off (wipes all content)}';

    protected $description = 'Reset the demo newspaper to its seeded articles, users and photos';

    public function handle(): int
    {
        if (! config('dispatch.demo.enabled') && ! $this->option('force')) {
            $this->error('The demo is off (DISPATCH_DEMO=false), so this would delete a real paper. Use --force if you mean it.');

            return self::FAILURE;
        }

        // Admin accounts (dispatch:make-admin) outlive the reset, password and all.
        $admins = User::where('role', User::ROLE_ADMIN)->get()
            ->map(fn (User $user) => $user->only('name', 'email', 'password', 'role', 'email_verified_at'))
            ->all();

        // Uploaded photos live on the media disk, one folder per photo.
        $disk = Storage::disk(config('media-library.disk_name'));
        foreach ($disk->directories() as $directory) {
            $disk->deleteDirectory($directory);
        }

        $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
        $this->call('cache:clear');

        foreach ($admins as $admin) {
            // Inserted as stored: the password is already a hash.
            User::query()->updateOrInsert(['email' => $admin['email']], [...$admin, 'created_at' => now(), 'updated_at' => now()]);
        }

        $this->info('The demo paper is fresh again'.($admins ? ' ('.count($admins).' admin account(s) kept).' : '.'));

        return self::SUCCESS;
    }
}
