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
        if (Schema::hasTable('newspapers')) {
            Schema::table('newspapers', function (Blueprint $table) {
                if (!Schema::hasColumn('newspapers', 'contact_person')) {
                    $table->string('contact_person')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('newspapers')) {
            Schema::table('newspapers', function (Blueprint $table) {
                if (Schema::hasColumn('newspapers', 'contact_person')) {
                    $table->dropColumn('contact_person');
                }
            });
        }
    }
};

