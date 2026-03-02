<?php

namespace Database\Seeders;

use App\Models\Practice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PracticeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Practice::factory()->create([
            "class_name" => "BS-SE",
            "student_name" => "Zamin",
            "student_number" => "23"

        ]);
        Practice::factory()->count(9)->create();
    }
}
