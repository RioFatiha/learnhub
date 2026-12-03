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
        // 1. Modify users table role column to support 'teacher', 'admin', 'student'
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(30) NOT NULL DEFAULT 'student'");

        // 2. Add teacher_id to courses table if it does not exist
        if (!Schema::hasColumn('courses', 'teacher_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->foreignId('teacher_id')->nullable()->after('category_id')->constrained('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('courses', 'teacher_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            });
        }

        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student'");
    }
};
