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
        // Make keyword field nullable in all media tables
        $tables = [
            'socialmedia_data',
            'web_data', 
            'videos',
            'webvideo_data',
            'televideo_data',
            'radiochannel_data'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'keyword')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('keyword')->nullable()->change();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'socialmedia_data',
            'web_data',
            'videos', 
            'webvideo_data',
            'televideo_data',
            'radiochannel_data'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'keyword')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('keyword')->nullable(false)->change();
                });
            }
        }
    }
};
