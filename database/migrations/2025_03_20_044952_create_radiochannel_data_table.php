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
        Schema::create('radiochannel_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('radiochannel_id');
            $table->string('headline');
            $table->text('content');
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('classification_id'); // Foreign key to categories table
            $table->string('keyword');
            $table->string('auther');
            $table->date('date')->nullable();
            $table->timestamps();
            
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('classification_id')->references('id')->on('classifications')->onDelete('cascade');
            $table->foreign('radiochannel_id')->references('id')->on('radiochannels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiochannel_data');
    }
};
