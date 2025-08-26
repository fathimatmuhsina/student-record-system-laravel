<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_teachers_table.php
public function up()
{
    Schema::create('teachers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('teacher_id')->unique();
        $table->string('email')->unique();
        $table->string('qualification');
        $table->foreignId('course_id')->constrained()->onDelete('cascade');
        $table->integer('experience')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // link with user
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
