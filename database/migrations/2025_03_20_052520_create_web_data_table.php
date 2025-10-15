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
        Schema::create('web_data', function (Blueprint $table) {
            $table->id();
            $table->string('photo')->nullable();// Adds the column after classification_id
            $table->string('headline');
            $table->text('content');
            $table->unsignedBigInteger('website_id');
            $table->string('url')->nullable(); // Add nullable() if missing
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('classification_id'); // Foreign key to categories table
            $table->string('keyword');
            $table->string('auther');
            $table->date('date')->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('classification_id')->references('id')->on('classifications')->onDelete('cascade');
            $table->foreign('website_id')->references('id')->on('websites')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_data');
    }
};
