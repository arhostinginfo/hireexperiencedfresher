<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateCertificate extends Model
{
    protected $fillable = ['candidate_profile_id', 'title', 'file_path'];
}
