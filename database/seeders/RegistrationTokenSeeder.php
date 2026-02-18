<?php

namespace Database\Seeders;

use App\Models\RegistrationToken;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegistrationTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate 10 registration tokens
        for ($i = 0; $i < 10; $i++) {
            RegistrationToken::create([
                'token' => RegistrationToken::generateUniqueToken(),
                'status' => 'unused',
            ]);
        }
    }
}
