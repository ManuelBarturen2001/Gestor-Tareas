<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'profesor@local.test')->value('id');
        $catId = DB::table('categories')->where('name', 'Trabajo')->value('id');
        $prioId = DB::table('priorities')->where('name', 'Media')->value('id');

        DB::table('tasks')->insert([
            [
                'title' => 'Preparar clase de matemáticas',
                'description' => 'Crear material didáctico para la próxima clase de álgebra.',
                'is_done' => false,
                'due_date' => now()->addDays(3),
                'user_id' => $userId,
                'category_id' => $catId,
                'priority_id' => $prioId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Revisar exámenes',
                'description' => 'Corregir los exámenes de los estudiantes y preparar retroalimentación.',
                'due_date' => now()->addDays(5),
                'is_done' => false,
                'user_id' => $userId,
                'category_id' => $catId,
                'priority_id' => $prioId,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
