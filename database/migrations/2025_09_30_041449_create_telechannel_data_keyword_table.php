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
        Schema::create('telechannel_data_keyword', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telechannel_data_id');
            $table->unsignedBigInteger('keyword_id');
            $table->timestamps();

            $table->foreign('telechannel_data_id')
                ->references('id')
                ->on('telechannel_data')
                ->onDelete('cascade');
                
            $table->foreign('keyword_id')
                ->references('id')
                ->on('keywords')
                ->onDelete('cascade');
                
            $table->unique(['telechannel_data_id', 'keyword_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telechannel_data_keyword');
    }
};
