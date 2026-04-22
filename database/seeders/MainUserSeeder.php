<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branch = \App\Models\Branch::firstOrCreate(
            ['code' => 'MAIN'],
            [
                'name' => 'Main',
                'is_active' => true,
            ]
        );

        \App\Models\User::firstOrCreate(
            ['username' => 'main'],
            [
                'name' => 'Main User',
                'username' => 'main',
                'email' => 'main@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'branch_id' => $branch->id,
                'role' => 'admin',
            ]
        );
    }
}
