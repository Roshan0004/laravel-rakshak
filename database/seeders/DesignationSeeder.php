<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Designation::truncate();

        Schema::enableForeignKeyConstraints();

        $designations = ['CSO', 'Dy. CSO', 'DMC', 'DSO', 'ASO', 'Head Guard', 'Jamadar', 'Security Guard'];

        $timestamp = now()->toDateTimeString();
        $insertData = [];

        foreach ($designations as $designation) {
            $insertData[] = [
                'slug' => strtr(strtolower($designation), ' ', '-'),
                'name' => $designation,
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        Designation::insert($insertData);
    }
}
