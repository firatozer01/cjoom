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
        // MySQL: modify enum to add 'culture' value
        \DB::statement("ALTER TABLE contents MODIFY COLUMN type ENUM('video','announcement','interview','launch','culture') NOT NULL DEFAULT 'video'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::statement("ALTER TABLE contents MODIFY COLUMN type ENUM('video','announcement','interview','launch') NOT NULL DEFAULT 'video'");
    }
};
