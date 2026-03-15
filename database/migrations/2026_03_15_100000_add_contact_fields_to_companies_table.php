<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('website_url');
            $table->string('employee_count')->nullable()->after('phone');
            $table->text('brands')->nullable()->after('employee_count');
            $table->string('contact_name')->nullable()->after('brands');
            $table->string('contact_title')->nullable()->after('contact_name');
            $table->string('contact_phone')->nullable()->after('contact_title');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['phone', 'employee_count', 'brands', 'contact_name', 'contact_title', 'contact_phone']);
        });
    }
};
