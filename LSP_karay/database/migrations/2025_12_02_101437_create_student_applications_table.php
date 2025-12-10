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
        Schema::create('student_applications', function (Blueprint $table) {
            $table->id();

            // relation to calon_mahasiswa table (login account)
            $table->foreignId('calon_mahasiswa_id')
                  ->constrained('calon_mahasiswa')
                  ->onDelete('cascade');

            // PERSONAL INFORMATION
            $table->string('full_name');
            $table->string('national_id')->nullable();      // NIK
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();           // male / female
            $table->string('religion')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();
            $table->string('email')->nullable();

            // PREVIOUS EDUCATION
            $table->string('school_name')->nullable();
            $table->year('graduation_year')->nullable();

            // FACULTY & MAJOR
            $table->foreignId('faculty_id')->nullable()->constrained('faculties');
            $table->foreignId('major_id')->nullable()->constrained('majors');

            // DOCUMENT UPLOAD
            $table->string('ijazah_path')->nullable();
            $table->string('kk_path')->nullable();
            $table->string('photo_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_applications');
    }
};
