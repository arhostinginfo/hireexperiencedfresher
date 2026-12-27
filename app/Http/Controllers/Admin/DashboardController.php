<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobRequirement;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'candidates' => CandidateProfile::count(),
                'companies' => Company::count(),
                'activeVacancies' => JobRequirement::published()->sum('vacancies'),
                'activeJobs' => JobRequirement::published()->count(),
                'applications' => JobApplication::count(),
                'pendingCompanies' => Company::where('status', 'pending')->count(),
            ],
            'pendingCompanies' => Company::where('status', 'pending')->with('industry:id,name')->latest()->take(6)->get(),
            'recentApplications' => JobApplication::with(['job:id,job_title,slug,company_id', 'job.company:id,company_name', 'candidate:id,full_name'])->latest()->take(8)->get(),
        ]);
    }
}
