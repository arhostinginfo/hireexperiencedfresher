<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyShortlist extends Model
{
    protected $fillable = ['company_id', 'candidate_profile_id', 'job_requirement_id', 'notes', 'last_contacted_at'];

    protected $casts = ['last_contacted_at' => 'datetime'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(CandidateProfile::class, 'candidate_profile_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobRequirement::class, 'job_requirement_id');
    }
}
