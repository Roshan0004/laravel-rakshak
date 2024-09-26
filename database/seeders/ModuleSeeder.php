<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Module::truncate();

        Schema::enableForeignKeyConstraints();

        $modules = ['User', 'Designation', 'Role'];

        $insertData = [];

        $timestamp = now();

        foreach ($modules as $module) {
            $insertData[] = [
                'slug' => strtr(strtolower($module), ' ', '-'),
                'name' => $module,
                'status' => true, 
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        Module::insert($insertData);
    }
}
