<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->timestamps();
        });

        // Existing content belongs to the original designer
        $clientId = DB::table('clients')->insertGetId(['name' => 'Studio One']);

        foreach (['projects', 'contact_messages'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->unsignedBigInteger('client_id')->nullable();
            });

            DB::table($name)->update(['client_id' => $clientId]);

            Schema::table($name, function (Blueprint $table) {
                $table->unsignedBigInteger('client_id')->nullable(false)->change();
                $table->foreign('client_id')->references('id')->on('clients');
            });
        }

        // Access rights
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->constrained();
            $table->string('role', 20)->default('editor');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_id');
            $table->dropColumn('role');
        });

        foreach (['projects', 'contact_messages'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('client_id');
            });
        }

        Schema::dropIfExists('clients');
    }
};
