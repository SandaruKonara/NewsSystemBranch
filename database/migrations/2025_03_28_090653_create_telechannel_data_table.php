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
        Schema::create('telechannel_data', function (Blueprint $table) {
            $table->id();
            $table->string('photo',300);
            $table->string('headline');
            $table->text('content');
            $table->unsignedBigInteger('telechannel_id'); // Foreign key to socialmedias table
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('classification_id'); // Foreign key to categories table
            $table->string('url')->nullable();
            $table->date('date')->nullable();
            $table->string('keyword');
            $table->string('author');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('classification_id')->references('id')->on('classifications')->onDelete('cascade');
            $table->foreign('telechannel_id')->references('id')->on('telechannels')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telechannel_data');
    }
};
