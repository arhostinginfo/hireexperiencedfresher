<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            // Personal details
            $table->string('full_name');
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable()->index();
            $table->string('state')->nullable();
            $table->string('contact_mobile', 20)->nullable();
            $table->string('contact_email')->nullable();
            // Experience
            $table->enum('experience_type', ['fresher', 'experienced'])->default('fresher')->index();
            // Employment
            $table->string('current_company')->nullable();
            $table->string('current_designation')->nullable()->index();
            $table->decimal('total_experience', 4, 1)->default(0)->index();
            // Skills
            $table->text('technical_skills')->nullable();
            $table->text('software_knowledge')->nullable();
            $table->text('core_competencies')->nullable();
            // Manufacturing skills (Production, Quality, Purchase, Stores, Maintenance, CNC, Tool Room, etc.)
            $table->json('manufacturing_skills')->nullable();
            $table->string('other_manufacturing_skills')->nullable();
            // Salary (annual, INR)
            $table->unsignedBigInteger('current_salary')->nullable();
            $table->unsignedBigInteger('expected_salary')->nullable();
            // Preferences
            $table->string('preferred_location')->nullable();
            $table->foreignId('preferred_industry_id')->nullable()->constrained('industry_categories')->nullOnDelete();
            $table->string('preferred_designation')->nullable();
            // Documents
            $table->string('photo_path')->nullable();
            $table->string('resume_path')->nullable();
            $table->timestamps();
        });

        Schema::create('candidate_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('qualification_id')->nullable()->constrained()->nullOnDelete();
            $table->string('specialization')->nullable();
            $table->string('university')->nullable();
            $table->unsignedSmallInteger('passing_year')->nullable();
            $table->timestamps();
        });

        Schema::create('candidate_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_certificates');
        Schema::dropIfExists('candidate_educations');
        Schema::dropIfExists('candidate_profiles');
    }
};
