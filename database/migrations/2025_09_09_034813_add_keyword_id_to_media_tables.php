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
        // Add keyword_id to socialmedia_data table
        Schema::table('socialmedia_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to web_data table
        Schema::table('web_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to videos table
        Schema::table('videos', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to webvideo_data table
        Schema::table('webvideo_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to televideo_data table
        Schema::table('televideo_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to radiochannel_data table
        Schema::table('radiochannel_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to telechannel_data table
        Schema::table('telechannel_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });

        // Add keyword_id to newspaper_data table
        Schema::table('newspaper_data', function (Blueprint $table) {
            $table->unsignedBigInteger('keyword_id')->nullable()->after('classification_id');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove keyword_id from all tables
        Schema::table('socialmedia_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('web_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('webvideo_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('televideo_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('radiochannel_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('telechannel_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });

        Schema::table('newspaper_data', function (Blueprint $table) {
            $table->dropForeign(['keyword_id']);
            $table->dropColumn('keyword_id');
        });
    }
};
