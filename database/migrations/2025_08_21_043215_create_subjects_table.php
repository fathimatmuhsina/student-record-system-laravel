<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_exams_table.php
public function up()
{
    Schema::create('subjects', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // subject name
    $table->foreignId('course_id')->constrained()->onDelete('cascade'); // which course
    $table->timestamps();
});
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
