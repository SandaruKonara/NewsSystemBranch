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
            // Check if 'auther' column exists before renaming
            if (Schema::hasColumn('webvideo_data', 'auther')) {
                $table->renameColumn('auther', 'author');
            }
            
            // Add keyword_id field if it doesn't exist
            if (!Schema::hasColumn('webvideo_data', 'keyword_id')) {
                $table->unsignedBigInteger('keyword_id')->nullable()->after('keyword');
                
                // Add foreign key constraint for keyword_id if the keywords table exists
                if (Schema::hasTable('keywords')) {
                    $table->foreign('keyword_id')
                          ->references('id')
                          ->on('keywords')
                          ->onDelete('set null');
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('webvideo_data', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['keyword_id']);
            
            // Drop keyword_id column
            $table->dropColumn('keyword_id');
            
            // Rename back to 'auther'
            $table->renameColumn('author', 'auther');
        });
    }
};
