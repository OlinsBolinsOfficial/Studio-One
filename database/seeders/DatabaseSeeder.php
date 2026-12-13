<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $logo = DB::table('projects')->insertGetId(['title' => 'Logo design', 'description' => 'Logo for a cafe']);
        $poster = DB::table('projects')->insertGetId(['title' => 'Poster series', 'description' => 'Posters for a festival']);

        DB::table('images')->insert([
            ['project_id' => $logo, 'file_path' => 'images/logo.png', 'alt_text' => 'Cafe logo'],
            ['project_id' => $poster, 'file_path' => 'images/poster.png', 'alt_text' => 'Festival poster'],
        ]);

        DB::table('contact_messages')->insert([
            'name' => 'Anna', 'email' => 'anna@example.com', 'message' => 'I would like a quote.',
        ]);
    }
}
