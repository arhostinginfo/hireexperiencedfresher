<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobRequirement;

/** Save shortlisted companies / jobs. */
class SavedController extends Controller
{
    public function index()
    {
        $profile = $this->candidate();

        return view('candidate.saved', [
            'jobs' => $profile->savedJobs()->with('company:id,company_name,slug,logo_path,status')->latest('saved_jobs.created_at')->get(),
            'companies' => $profile->savedCompanies()->with('industry:id,name')->latest('saved_companies.created_at')->get(),
        ]);
    }

    public function toggleJob(JobRequirement $job)
    {
        $result = $this->candidate()->savedJobs()->toggle($job->id);

        return back()->with('success', $result['attached'] ? 'Job saved to your shortlist.' : 'Job removed from your shortlist.');
    }

    public function toggleCompany(Company $company)
    {
        $result = $this->candidate()->savedCompanies()->toggle($company->id);

        return back()->with('success', $result['attached'] ? 'Company saved to your shortlist.' : 'Company removed from your shortlist.');
    }
}
