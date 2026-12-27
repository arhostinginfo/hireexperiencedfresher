<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateProfile extends Model
{
    /** Manufacturing skill options shown on the biodata form. */
    public const MANUFACTURING_SKILLS = [
        'Production', 'Quality', 'Purchase', 'Stores', 'Maintenance', 'CNC', 'Tool Room',
    ];

    protected $fillable = [
        'user_id', 'full_name', 'dob', 'gender', 'address', 'city', 'state', 'contact_mobile', 'contact_email',
        'experience_type', 'current_company', 'current_designation', 'total_experience',
        'technical_skills', 'software_knowledge', 'core_competencies',
        'manufacturing_skills', 'other_manufacturing_skills',
        'current_salary', 'expected_salary',
        'preferred_location', 'preferred_industry_id', 'preferred_designation',
        'photo_path', 'resume_path',
    ];

    protected $casts = [
        'dob' => 'date',
        'manufacturing_skills' => 'array',
        'total_experience' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(CandidateEducation::class)->orderByDesc('passing_year');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(CandidateCertificate::class);
    }

    public function preferredIndustry(): BelongsTo
    {
        return $this->belongsTo(IndustryCategory::class, 'preferred_industry_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function savedJobs(): BelongsToMany
    {
        return $this->belongsToMany(JobRequirement::class, 'saved_jobs')->withTimestamps();
    }

    public function savedCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'saved_companies')->withTimestamps();
    }

    public function isFresher(): bool
    {
        return $this->experience_type === 'fresher';
    }

    /** Percentage of biodata sections filled, shown on the dashboard. */
    public function completion(): int
    {
        $checks = [
            $this->dob && $this->gender && $this->address,
            $this->educations()->exists(),
            $this->isFresher() || ($this->current_company && $this->current_designation),
            (bool) $this->technical_skills,
            ! empty($this->manufacturing_skills),
            $this->expected_salary !== null,
            $this->preferred_location && $this->preferred_designation,
            (bool) $this->photo_path,
        ];

        return (int) round(count(array_filter($checks)) / count($checks) * 100);
    }

    public function scopeSearch(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['qualification_id'] ?? null, fn ($q, $v) => $q->whereHas('educations', fn ($e) => $e->where('qualification_id', $v)))
            ->when($f['experience_type'] ?? null, fn ($q, $v) => $q->where('experience_type', $v))
            ->when(isset($f['min_exp']) && $f['min_exp'] !== '', fn ($q) => $q->where('total_experience', '>=', (float) $f['min_exp']))
            ->when(isset($f['max_exp']) && $f['max_exp'] !== '', fn ($q) => $q->where('total_experience', '<=', (float) $f['max_exp']))
            ->when($f['designation'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('current_designation', 'like', "%{$v}%")
                ->orWhere('preferred_designation', 'like', "%{$v}%")))
            ->when($f['skills'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('technical_skills', 'like', "%{$v}%")
                ->orWhere('software_knowledge', 'like', "%{$v}%")
                ->orWhere('core_competencies', 'like', "%{$v}%")
                ->orWhere('manufacturing_skills', 'like', "%{$v}%")
                ->orWhere('other_manufacturing_skills', 'like', "%{$v}%")))
            ->when($f['location'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('city', 'like', "%{$v}%")
                ->orWhere('preferred_location', 'like', "%{$v}%")));
    }
}
