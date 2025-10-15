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
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->after('name');
                $table->unique('username');
            }

            if (!Schema::hasColumn('users', 'service_no')) {
                $table->string('service_no')->after('username')->unique();
            }

            if (!Schema::hasColumn('users', 'service_number')) {
                $table->string('service_number')->nullable()->after('service_no');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'service_number')) {
                $table->dropColumn('service_number');
            }
            if (Schema::hasColumn('users', 'service_no')) {
                // unique index will drop automatically with column in MySQL
                $table->dropColumn('service_no');
            }
            if (Schema::hasColumn('users', 'username')) {
                // drop unique index explicitly if present then drop column
                try {
                    $table->dropUnique('users_username_unique');
                } catch (\Throwable $e) {
                    // ignore if index name differs or was already dropped
                }
                $table->dropColumn('username');
            }
        });
    }
};
