<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobRequirement;
use App\Notifications\ApplicationSubmitted;

class ApplicationController extends Controller
{
    public function index()
    {
        return view('candidate.applications', [
            'applications' => $this->candidate()->applications()
                ->with('job.company:id,company_name,slug,logo_path')
                ->latest()->paginate(15),
        ]);
    }

    public function store(JobRequirement $job)
    {
        $profile = $this->candidate();
        abort_unless($job->status === 'active' && $job->company->isApproved(), 404);

        if (! $profile->dob || ! $profile->educations()->exists()) {
            return redirect()->route('candidate.profile.edit')->with('error', 'Please complete your biodata before applying for jobs.');
        }

        $application = JobApplication::firstOrCreate(
            ['job_requirement_id' => $job->id, 'candidate_profile_id' => $profile->id],
            ['status' => 'applied']
        );

        if ($application->wasRecentlyCreated) {
            $profile->user->notify(new ApplicationSubmitted($application));
            $job->company->user->notify(new ApplicationSubmitted($application));
        }

        return back()->with('success', 'Your application has been submitted. Track its status under My Applications.');
    }
}
