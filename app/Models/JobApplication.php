<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    public const STATUSES = [
        'applied' => 'Applied',
        'under_review' => 'Under Review',
        'shortlisted' => 'Shortlisted',
        'rejected' => 'Not Selected',
        'selected' => 'Selected',
    ];

    protected $fillable = ['job_requirement_id', 'candidate_profile_id', 'status'];

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobRequirement::class, 'job_requirement_id');
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(CandidateProfile::class, 'candidate_profile_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'shortlisted', 'selected' => 'success',
            'rejected' => 'danger',
            'under_review' => 'warning',
            default => 'primary',
        };
    }
}
