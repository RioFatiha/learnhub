<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify orders table status column to allow 'approved', 'rejected', 'waiting_verification', etc.
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'pending'");

        // Modify payments table status column
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'pending'");

        // Modify courses table level and status column to support all levels and statuses
        DB::statement("ALTER TABLE `courses` MODIFY COLUMN `level` VARCHAR(30) NOT NULL DEFAULT 'beginner'");
        DB::statement("ALTER TABLE `courses` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending', 'completed', 'cancelled') NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE `courses` MODIFY COLUMN `level` ENUM('beginner', 'intermediate') NOT NULL");
        DB::statement("ALTER TABLE `courses` MODIFY COLUMN `status` ENUM('draft', 'published') NOT NULL DEFAULT 'draft'");
    }
};
