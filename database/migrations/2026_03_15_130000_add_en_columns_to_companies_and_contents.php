<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->text('description_en')->nullable()->after('description');
            $table->string('brands_en', 1000)->nullable()->after('brands');
        });

        Schema::table('contents', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->text('description_en')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['description_en', 'brands_en']);
        });

        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en']);
        });
    }
};
