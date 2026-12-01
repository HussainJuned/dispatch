<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The newsroom: the shared demo login and the reporters who wrote the demo articles (invented
 * names, random passwords: they are bylines only). Real admins are made with
 * `php artisan dispatch:make-admin you@example.com`.
 */
class UserSeeder extends Seeder
{
    /** Key used in content/articles.php => name. */
    public const REPORTERS = [
        'marsh' => 'Eleanor Marsh',
        'okafor' => 'Daniel Okafor',
        'herrera' => 'Tomás Herrera',
        'raman' => 'Priya Raman',
        'nakamura' => 'Kenji Nakamura',
        'delacroix' => 'Julien Delacroix',
    ];

    public function run(): void
    {
        $this->user('Demo Editor', config('dispatch.demo.email'), config('dispatch.demo.password'), User::ROLE_DEMO);

        foreach (self::REPORTERS as $key => $name) {
            $this->user($name, "{$key}@dispatch.test", Str::password(24), User::ROLE_EDITOR);
        }
    }

    private function user(string $name, string $email, string $password, string $role): void
    {
        User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => $password,
            'role' => $role,
            'email_verified_at' => now(),
        ]);
    }
}
