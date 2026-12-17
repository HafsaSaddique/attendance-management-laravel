<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * All tables of the Attendance Management System.
 * (Old table names in brackets: they come from the original plain-PHP version.)
 */
return new class extends Migration
{
    public function up(): void
    {
        // [tbladmin]
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // [tblclass]
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_name')->unique();
            $table->timestamps();
        });

        // [tblclassarms]
        Schema::create('class_arms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->string('class_arm_name');
            $table->boolean('is_assigned')->default(false);
            $table->timestamps();
            $table->unique(['class_id', 'class_arm_name']);
        });

        // [tblterm]
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->string('term_name', 20);
            $table->timestamps();
        });

        // [tblsessionterm]
        Schema::create('session_terms', function (Blueprint $table) {
            $table->id();
            $table->string('session_name', 50);
            $table->foreignId('term_id')->constrained('terms')->restrictOnDelete();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(['session_name', 'term_id']);
        });

        // [tblclassteacher]
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone_no', 50)->nullable();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('class_arm_id')->constrained('class_arms')->restrictOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });

        // [tblstudents]
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('other_name')->nullable();
            $table->string('admission_number')->unique();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('class_arm_id')->constrained('class_arms')->restrictOnDelete();
            $table->timestamps();
        });

        // [tblattendance]
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->foreignId('class_arm_id')->constrained('class_arms')->restrictOnDelete();
            $table->foreignId('session_term_id')->constrained('session_terms')->restrictOnDelete();
            $table->boolean('status')->default(false); // true = Present, false = Absent
            $table->date('date_taken');
            $table->timestamps();
            $table->unique(['student_id', 'date_taken']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('session_terms');
        Schema::dropIfExists('terms');
        Schema::dropIfExists('class_arms');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('admins');
    }
};
