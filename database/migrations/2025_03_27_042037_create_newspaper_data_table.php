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
        Schema::create('newspaper_data', function (Blueprint $table) {
            $table->id();
            $table->string('photo',300);
            $table->string('headline'); // Headline of the newspaper
            $table->text('content'); // Content of the newspaper
            $table->unsignedBigInteger('newspaper_id'); // Newspaper name
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('classification_id'); // Foreign key to categories table
            $table->string('page_no'); // Page number
            $table->date('newspaper_date');
            $table->string('author'); // Date of the newspaper
            $table->string('keyword');
            $table->timestamps();
            
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('classification_id')->references('id')->on('classifications')->onDelete('cascade');
            $table->foreign('newspaper_id')->references('id')->on('newspapers')->onDelete('cascade');
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newspaper_data');
    }
};
