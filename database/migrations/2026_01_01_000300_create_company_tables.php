<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name')->index();          // Registered / Trade name
            $table->string('slug')->unique();
            $table->foreignId('industry_category_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('company_type', ['OEM', 'Tier 1', 'Tier 2', 'Ancillary']);
            $table->text('address')->nullable();
            $table->string('city')->index();
            $table->string('state');
            $table->string('website')->nullable();
            $table->string('contact_person');                 // HR / Recruitment Manager
            $table->string('contact_mobile', 20);
            $table->string('contact_email');
            $table->text('profile')->nullable();              // Brief company introduction
            $table->longText('description')->nullable();
            $table->string('logo_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->string('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('job_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('job_title')->index();             // Designation required
            $table->string('slug')->unique();
            $table->string('department')->index();
            $table->foreignId('qualification_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('min_experience', 4, 1)->default(0)->index();
            $table->decimal('max_experience', 4, 1)->default(0);
            $table->text('skills');
            $table->string('industry_experience')->nullable();
            $table->string('job_location')->index();
            $table->unsignedBigInteger('salary_min')->nullable();
            $table->unsignedBigInteger('salary_max')->nullable();
            $table->unsignedInteger('vacancies')->default(1);
            $table->longText('job_description');
            $table->enum('employment_type', ['full_time', 'contract'])->default('full_time');
            $table->enum('status', ['active', 'closed'])->default('active')->index();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_requirement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['applied', 'under_review', 'shortlisted', 'rejected', 'selected'])->default('applied')->index();
            $table->timestamps();
            $table->unique(['job_requirement_id', 'candidate_profile_id']);
        });

        // Candidate saved (shortlisted) jobs and companies
        Schema::create('saved_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_requirement_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['candidate_profile_id', 'job_requirement_id']);
        });

        Schema::create('saved_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['candidate_profile_id', 'company_id']);
        });

        // Company shortlisted candidate records
        Schema::create('company_shortlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_requirement_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamps();
            $table->unique(['company_id', 'candidate_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_shortlists');
        Schema::dropIfExists('saved_companies');
        Schema::dropIfExists('saved_jobs');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_requirements');
        Schema::dropIfExists('companies');
    }
};
