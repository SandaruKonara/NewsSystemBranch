<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newspaper_data', function (Blueprint $table) {
            $table->string('pdf_document')->nullable()->after('photo');
        });
    }

    public function down(): void
    {
        Schema::table('newspaper_data', function (Blueprint $table) {
            $table->dropColumn('pdf_document');
        });
    }
};



