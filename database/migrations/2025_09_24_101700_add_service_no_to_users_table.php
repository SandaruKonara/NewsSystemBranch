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
            // Add service_no as nullable to avoid breaking existing records; keep it unique for new inserts
            if (!Schema::hasColumn('users', 'service_no')) {
                $table->string('service_no')->nullable()->unique()->after('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'service_no')) {
                $table->dropUnique('users_service_no_unique');
                $table->dropColumn('service_no');
            }
        });
    }
};
