<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if the user already exists
        if (!User::where('email', 'chidi@builderstreak.com')->exists()) {
            User::create([
                'name' => 'Chidi Anagonye',
                'email' => 'chidi@builderstreak.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'), // You can change this default password
                'google_id' => '',
            ]);
        }
    }
}
