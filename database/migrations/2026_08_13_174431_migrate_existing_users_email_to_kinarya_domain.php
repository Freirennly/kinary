<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('users')->where('id', 8)->update(['email' => 'admin@kinarya.id']);
        DB::table('users')->where('id', 9)->update(['email' => 'fahry@kinarya.id']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->where('id', 8)->update(['email' => 'admin@karanganyargis.com']);
        DB::table('users')->where('id', 9)->update(['email' => 'fahry@kinarya.com']);
    }
};
