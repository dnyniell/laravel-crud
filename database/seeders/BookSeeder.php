<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $book = [
            [
                'title' => 'Adventure of an Unknown Developer',
                'author' => 'Daniell',
                'year_published' => '2022', 
                'created_at' => now(),
                'updated_at' => now(),

            ],

            [
                'title' => 'A Lonely World',
                'author' => 'Daniell',
                'year_published' => '2023', 
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('book')->insert($book);
    }
}
