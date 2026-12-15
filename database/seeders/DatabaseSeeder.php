<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $logo = DB::table('projects')->insertGetId(['title' => 'Es esmu salāts', 'description' => 'Paldies par uzmanību']);
        $poster = DB::table('projects')->insertGetId(['title' => 'Briesmonis', 'description' => 'Man ir bail']);

        DB::table('images')->insert([
            ['project_id' => $logo, 'file_path' => 'images/logo.png', 'alt_text' => 'Monstrs'],
            ['project_id' => $poster, 'file_path' => 'images/poster.png', 'alt_text' => 'Hey Hey Hey'],
        ]);

        DB::table('contact_messages')->insert([
            'name' => 'Cau', 'email' => 'Minins@rtu.lv', 'message' => 'Man ir loti bail',
        ]);
    }
}
