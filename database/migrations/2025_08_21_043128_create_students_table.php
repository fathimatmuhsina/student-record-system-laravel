<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_students_table.php
public function up()
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('admission_number')->unique();
        $table->string('name');
        $table->string('email')->unique();
        $table->date('dob')->nullable(); 
        $table->foreignId('course_id')->constrained()->onDelete('cascade');
        $table->string('mobile_number');
        $table->string('guardian_name');
        $table->string('guardian_phone');
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // link with user
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
