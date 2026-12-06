<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (App::environment('local')) {
            $user = User::firstOrCreate(
                ['email' => env('SEED_USER_EMAIL', 'test@test.com')],
                [
                    'name' => env('SEED_USER_NAME', 'Person'),
                    'password' => Hash::make(env('SEED_USER_PASSWORD', 'password')),
                    'timezone' => 'America/Chicago',
                    'trial_ends_at' => now()->addYears(10),
                ],
            );

            if (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        $this->call(AccountSeeder::class);
    }
}
