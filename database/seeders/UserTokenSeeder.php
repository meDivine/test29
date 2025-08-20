<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $token = $user->createToken('test-token')->plainTextToken;
            echo "User {$user->email} token: {$token}\n";
        }
    }
}
