<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudioUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'editor@studio.example')->exists()) {
            return;
        }

        User::forceCreate([
            'name' => 'Studio Editor',
            'email' => 'editor@studio.example',
            'password' => 'password', // sample only
            'client_id' => DB::table('clients')->where('name', 'Studio One')->value('id'),
        ]);
    }
}
