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
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->string("uuid", 36)->unique()->after("id");
            $table->foreignId('course_student_id')->constrained('course_students')->onDelete('restrict');
            $table->foreignId('lecture_session_id')->constrained('lecture_sessions')->onDelete('restrict');
            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();

            $table->unique([
                'course_student_id',
                'lecture_session_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
