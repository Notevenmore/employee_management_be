<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // ---------- USERS ----------
        $roles = ['admin', 'staff'];
        for ($i = 1; $i <= 5; $i++) {
            DB::table('users')->insert([
                'name' => $faker->name,
                'username' => 'user' . $i,
                'password' => Hash::make('password123'),
                'role' => $roles[array_rand($roles)],
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ---------- COMPANY STRUCTURES ----------
        // Head office
        DB::table('company_structures')->insert([
            ['name' => 'Head Office', 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()]
        ]);

        // Departments
        $departments = ['Finance', 'HR', 'IT', 'Marketing'];
        foreach ($departments as $index => $dept) {
            DB::table('company_structures')->insert([
                'name' => $dept . ' Department',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
