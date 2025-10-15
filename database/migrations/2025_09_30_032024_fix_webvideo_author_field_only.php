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
        Schema::table('webvideo_data', function (Blueprint $table) {
            // Check if 'auther' column exists and rename it to 'author'
            if (Schema::hasColumn('webvideo_data', 'auther')) {
                $table->renameColumn('auther', 'author');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('webvideo_data', function (Blueprint $table) {
            // Rename back to 'auther' if 'author' exists
            if (Schema::hasColumn('webvideo_data', 'author')) {
                $table->renameColumn('author', 'auther');
            }
        });
    }
};
