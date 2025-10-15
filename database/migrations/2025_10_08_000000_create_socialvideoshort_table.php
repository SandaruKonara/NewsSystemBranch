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
        Schema::create('socialvideoshort', function (Blueprint $table) {
            $table->id();
            $table->string('video')->nullable();
            $table->string('url')->nullable();
            $table->unsignedBigInteger('socialmedia_id'); // Foreign key to socialmedias table
            $table->string('headline');
            $table->text('content');
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('classification_id'); // Foreign key to classifications table
            $table->unsignedBigInteger('keyword_id')->nullable(); // Foreign key to keywords table
            $table->string('keyword')->nullable();
            $table->string('author')->nullable();
            $table->date('date')->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('classification_id')->references('id')->on('classifications')->onDelete('cascade');
            $table->foreign('socialmedia_id')->references('id')->on('socialmedias')->onDelete('cascade');
            $table->foreign('keyword_id')->references('id')->on('keywords')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('socialvideoshort');
    }
};
