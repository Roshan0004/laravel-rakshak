<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Roshp\LaravelRakshak\Models\ModelHasRole;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        User::truncate();
        ModelHasRole::truncate();

        Schema::enableForeignKeyConstraints();

        $user = User::create([
            'name' => 'Roshan Poojary',
            'email' => 'roshan.poojary@example.com',
            'password' => bcrypt('password'),
            'designation_id' => 1,
            'status' => true,
        ]);

        /** @var User $user */
        $user->assignRole(['Super Admin', 'Admin'])->save();

        $user = User::create([
            'name' => 'Aditya Hinge',
            'email' => 'adityahinge@example.com',
            'password' => bcrypt('password'),
            'designation_id' => 1,
            'status' => true,
        ]);

        /** @var User $user */
        $user->assignRole(['Super Admin', 'Admin'])->save();

        $user = User::create([
            'name' => 'Snyam Sharma',
            'email' => 'anyamsharma@example.com',
            'password' => bcrypt('password'),
            'designation_id' => 1,
            'status' => true,
        ]);

        /** @var User $user */
        $user->assignRole(['Super Admin', 'Admin'])->save();

        $user = User::create([
            'name' => 'Ruqaiya Kalyanwala',
            'email' => 'ruqaiyakalyanwala@example.com',
            'password' => bcrypt('password'),
            'designation_id' => 1,
            'status' => true,
        ]);

        /** @var User $user */
        $user->assignRole(['Super Admin', 'Admin'])->save();
    }
}
