<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Designation;
use App\Models\Qualification;
use App\Services\BiodataPdf;
use Illuminate\Http\Request;

/** Candidate search, biodata view and PDF download (Module 2-D). */
class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['qualification_id', 'experience_type', 'min_exp', 'max_exp', 'designation', 'skills', 'location']);

        $candidates = CandidateProfile::query()
            ->whereHas('user', fn ($q) => $q->where('is_active', true)->whereNotNull('email_verified_at'))
            ->whereNotNull('dob')
            ->search($filters)
            ->with('educations.qualification:id,name')
            ->latest('updated_at')
            ->paginate(20)->withQueryString();

        return view('company.candidates.index', [
            'candidates' => $candidates,
            'filters' => $filters,
            'qualifications' => Qualification::active()->get(),
            'designations' => Designation::active()->pluck('name'),
            'shortlistedIds' => $this->company()->shortlists()->pluck('candidate_profile_id')->all(),
        ]);
    }

    public function show(CandidateProfile $candidate)
    {
        $shortlist = $this->company()->shortlists()->where('candidate_profile_id', $candidate->id)->first();

        return view('company.candidates.show', BiodataPdf::data($candidate) + [
            'candidate' => $candidate->load('certificates'),
            'shortlist' => $shortlist,
            'jobs' => $this->company()->jobs()->where('status', 'active')->pluck('job_title', 'id'),
        ]);
    }

    public function pdf(CandidateProfile $candidate)
    {
        return BiodataPdf::download($candidate);
    }
}
