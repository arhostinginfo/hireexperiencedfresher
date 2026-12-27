<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class JobRequirement extends Model
{
    public const DEPARTMENTS = [
        'Production', 'Quality', 'Purchase', 'Stores', 'HR', 'Accounts',
        'Maintenance', 'Tool Room', 'Design & Engineering', 'Sales & Marketing', 'Other',
    ];

    public const EMPLOYMENT_TYPES = ['full_time' => 'Full-time', 'contract' => 'Contract'];

    protected $fillable = [
        'company_id', 'job_title', 'slug', 'department', 'qualification_id', 'min_experience', 'max_experience',
        'skills', 'industry_experience', 'job_location', 'salary_min', 'salary_max', 'vacancies',
        'job_description', 'employment_type', 'status',
    ];

    protected $casts = [
        'min_experience' => 'float',
        'max_experience' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (JobRequirement $j) {
            $j->slug ??= Str::slug($j->job_title . ' ' . $j->job_location) . '-' . Str::lower(Str::random(6));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function isFresherJob(): bool
    {
        return $this->min_experience <= 0;
    }

    public function experienceLabel(): string
    {
        if ($this->isFresherJob() && $this->max_experience <= 0) {
            return 'Fresher';
        }

        return rtrim(rtrim(number_format($this->min_experience, 1), '0'), '.') . ' - '
            . rtrim(rtrim(number_format($this->max_experience, 1), '0'), '.') . ' yrs';
    }

    public function salaryLabel(): string
    {
        if (! $this->salary_min && ! $this->salary_max) {
            return 'Not disclosed';
        }
        $fmt = fn ($v) => '₹' . number_format($v / 100000, 1) . ' L';

        return trim(($this->salary_min ? $fmt($this->salary_min) : '') . ' - ' . ($this->salary_max ? $fmt($this->salary_max) : ''), ' -') . ' p.a.';
    }

    /** Visible to the public: active and posted by an approved company. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'active')->whereHas('company', fn ($c) => $c->where('status', 'approved'));
    }

    public function scopeFresher(Builder $q): Builder
    {
        return $q->where('min_experience', '<=', 0);
    }

    public function scopeExperienced(Builder $q): Builder
    {
        return $q->where('min_experience', '>', 0);
    }

    /**
     * Candidate job search: company name, industry category, designation, qualification,
     * experience (fresher / experienced), technical skills, location and salary range.
     */
    public function scopeSearch(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['company'] ?? null, fn ($q, $v) => $q->whereHas('company', fn ($c) => $c->where('company_name', 'like', "%{$v}%")))
            ->when($f['industry'] ?? null, function ($q, $v) {
                $cat = IndustryCategory::find($v);
                $ids = $cat ? $cat->familyIds() : [$v];
                $q->whereHas('company', fn ($c) => $c->whereIn('industry_category_id', $ids));
            })
            ->when($f['designation'] ?? null, fn ($q, $v) => $q->where('job_title', 'like', "%{$v}%"))
            ->when($f['qualification_id'] ?? null, fn ($q, $v) => $q->where('qualification_id', $v))
            ->when(($f['experience'] ?? null) === 'fresher', fn ($q) => $q->fresher())
            ->when(($f['experience'] ?? null) === 'experienced', fn ($q) => $q->experienced())
            ->when($f['skills'] ?? null, fn ($q, $v) => $q->where('skills', 'like', "%{$v}%"))
            ->when($f['location'] ?? null, fn ($q, $v) => $q->where('job_location', 'like', "%{$v}%"))
            ->when($f['salary_min'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('salary_max', '>=', (int) $v * 100000)->orWhereNull('salary_max')))
            ->when($f['salary_max'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('salary_min', '<=', (int) $v * 100000)->orWhereNull('salary_min')));
    }
}
