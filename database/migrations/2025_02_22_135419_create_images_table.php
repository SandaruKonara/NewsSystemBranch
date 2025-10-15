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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('image_path'); // Store the image path
            $table->text('extracted_text'); // Store the extracted text
            $table->string('news_category')->nullable();
            $table->string('news_paper_name')->nullable();
            $table->string('page_no')->nullable();
            $table->text('article_summary')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
