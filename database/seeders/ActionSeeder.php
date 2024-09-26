<?php

namespace Database\Seeders;

use App\Models\Action;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Action::truncate();

        Schema::enableForeignKeyConstraints();

        $actions = ['List', 'View', 'Add', 'Update', 'Delete', 'Export', 'Import'];

        $insertData = [];

        $timestamp = now();

        foreach ($actions as $action) {
            $insertData[] = [
                'slug' => strtr(strtolower($action), ' ', '-'),
                'name' => $action,
                'status' => true, 
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        Action::insert($insertData);
    }
}
