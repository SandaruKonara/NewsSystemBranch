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
        Schema::create('telechannel_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telechannel_data_id');
            $table->string('image_path');
            $table->string('original_name')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->foreign('telechannel_data_id')->references('id')->on('telechannel_data')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telechannel_images');
    }
};
