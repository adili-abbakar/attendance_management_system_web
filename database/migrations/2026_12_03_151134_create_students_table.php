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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string("uuid", 36)->unique()->after("id");
            $table->foreignId('academic_program_id')->constrained('academic_programs')->onDelete('restrict');
            $table->foreignId('institution_id')->constrained('institutions')->onDelete('restrict');
            $table->foreignId('admission_session_id')->constrained('academic_sessions')->setNullOnDelete();
            $table->string('name');
            $table->string('admission_number')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['institution_id', 'admission_number']);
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
