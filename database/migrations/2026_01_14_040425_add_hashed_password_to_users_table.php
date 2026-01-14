<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('hashed_password')->nullable()->after('password');
        });
        
        // Copy existing passwords to hashed_password
        DB::statement('UPDATE users SET hashed_password = password WHERE hashed_password IS NULL');
        
        // Now make it not nullable
        Schema::table('users', function (Blueprint $table) {
            $table->string('hashed_password')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('hashed_password');
        });
    }
};
