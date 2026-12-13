<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SecondClientSeeder extends Seeder
{
    public function run(): void
    {
        $clientId = DB::table('clients')->insertGetId(['name' => 'Second Client']);

        User::forceCreate([
            'name' => 'Second Editor',
            'email' => 'editor@second.example',
            'password' => 'password', // sample only, hashed by the User model
            'client_id' => $clientId,
        ]);

        DB::table('projects')->insert([
            'title' => 'Website redesign',
            'description' => 'Sample project',
            'client_id' => $clientId,
        ]);
    }
}
