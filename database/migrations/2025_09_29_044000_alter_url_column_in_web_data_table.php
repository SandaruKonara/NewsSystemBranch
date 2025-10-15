<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Use raw SQL to avoid requiring doctrine/dbal for changing column types
        DB::statement('ALTER TABLE `web_data` MODIFY `url` TEXT NULL');
    }

    public function down(): void
    {
        // Revert back to VARCHAR(255)
        DB::statement('ALTER TABLE `web_data` MODIFY `url` VARCHAR(255) NULL');
    }
};
