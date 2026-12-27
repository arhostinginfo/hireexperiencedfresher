<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateEducation extends Model
{
    protected $table = 'candidate_educations';

    protected $fillable = ['candidate_profile_id', 'qualification_id', 'specialization', 'university', 'passing_year'];

    public function qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class);
    }
}
