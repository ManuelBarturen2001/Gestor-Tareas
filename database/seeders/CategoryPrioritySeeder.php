<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategoryPrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Trabajo', 'color'=> '#0f62fe', 'created_at' => Carbon::now()],
            ['name' => 'Personal', 'color'=> '#00b24b', 'created_at' => Carbon::now()],
            ['name' => 'Estudio', 'color'=> '#ffb020', 'created_at' => Carbon::now()]
        ]);

        DB::table('priorities')->insert([
            ['name' => 'Baja', 'level'=> 1, 'created_at' => Carbon::now()],
            ['name' => 'Media', 'level'=> 2, 'created_at' => Carbon::now()],
            ['name' => 'Alta', 'level'=> 3, 'created_at' => Carbon::now()]
        ]);
    }
}
