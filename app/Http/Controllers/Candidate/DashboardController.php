<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobRequirement;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = $this->candidate();

        $recommended = JobRequirement::published()
            ->when($profile->isFresher(), fn ($q) => $q->fresher(), fn ($q) => $q->where('max_experience', '>=', $profile->total_experience))
            ->when($profile->preferred_designation, fn ($q, $v) => $q->where('job_title', 'like', '%' . strtok($v, ' ') . '%'))
            ->whereDoesntHave('applications', fn ($q) => $q->where('candidate_profile_id', $profile->id))
            ->with('company:id,company_name,slug,logo_path')
            ->latest()->take(4)->get();

        return view('candidate.dashboard', [
            'profile' => $profile,
            'completion' => $profile->completion(),
            'counts' => [
                'applied' => $profile->applications()->count(),
                'shortlisted' => $profile->applications()->whereIn('status', ['shortlisted', 'selected'])->count(),
                'savedJobs' => $profile->savedJobs()->count(),
                'savedCompanies' => $profile->savedCompanies()->count(),
            ],
            'recentApplications' => $profile->applications()->with('job.company:id,company_name,slug,logo_path')->latest()->take(5)->get(),
            'recommended' => $recommended,
        ]);
    }
}
