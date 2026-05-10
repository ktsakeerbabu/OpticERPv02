<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OpticalErpSeeder::class,
            ChartOfAccountsSeeder::class,
        ]);

        // Default admin user
        $branch = \App\Models\Branch::first();
        $admin = User::firstOrCreate(
            ['email' => 'admin@optical.com'],
            [
                'name' => 'Admin', 
                'username' => 'admin',
                'email' => 'admin@optical.com', 
                'password' => Hash::make('password'),
                'branch_id' => $branch->id
            ]
        );

        // Seed sample employees and create corresponding users
        $branches = \App\Models\Branch::all();
        if ($branches->isNotEmpty()) {
            $branch = $branches->first();

            $employees = [
                [
                    'username'       => 'sakkir',
                    'name'           => 'Sakkir Babu',
                    'role'           => 'sales_staff',
                    'designation'    => 'Sales Manager',
                    'is_sales_person'=> true,
                ],
                [
                    'username'       => 'thanusha',
                    'name'           => 'Thanu Sha PV',
                    'role'           => 'sales_staff',
                    'designation'    => 'Sales Staff',
                    'is_sales_person'=> true,
                ],
                [
                    'username'       => 'drkarim',
                    'name'           => 'Dr. Karim',
                    'role'           => 'optometrist',
                    'designation'    => 'Optometrist',
                    'is_sales_person'=> false,
                ]
            ];

            foreach ($employees as $empData) {
                Employee::firstOrCreate(['username' => $empData['username']], array_merge($empData, [
                    'branch_id' => $branch->id,
                    'password'  => Hash::make('password'),
                    'is_active' => true,
                ]));

                User::firstOrCreate(['username' => $empData['username']], [
                    'name'      => $empData['name'],
                    'username'  => $empData['username'],
                    'email'     => $empData['username'] . '@optical.com',
                    'password'  => Hash::make('password'),
                    'branch_id' => $branch->id,
                ]);
            }
        }
    }
}
