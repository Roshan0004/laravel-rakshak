<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Role::truncate();

        Schema::enableForeignKeyConstraints();

        $roles = ['Super Admin', 'Admin', 'ASO', 'Head Guard', 'Security Guard'];

        $timestamp = now()->toDateTimeString();
        $insertData = [];

        foreach ($roles as $role) {
            $insertData[] = [
                'slug' => strtr(strtolower($role), ' ', '-'),
                'name' => $role,
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        Role::insert($insertData);
    }
}
