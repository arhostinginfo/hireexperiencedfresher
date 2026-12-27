<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $company = $this->company();
        $appQuery = JobApplication::whereHas('job', fn ($q) => $q->where('company_id', $company->id));

        return view('company.dashboard', [
            'company' => $company,
            'counts' => [
                'activeJobs' => $company->jobs()->where('status', 'active')->count(),
                'applications' => (clone $appQuery)->count(),
                'newApplications' => (clone $appQuery)->where('status', 'applied')->count(),
                'shortlisted' => $company->shortlists()->count(),
            ],
            'recentApplications' => (clone $appQuery)->with(['job:id,job_title,slug', 'candidate:id,full_name,experience_type,total_experience,city'])
                ->latest()->take(8)->get(),
        ]);
    }
}
