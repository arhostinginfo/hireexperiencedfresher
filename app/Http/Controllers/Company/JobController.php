<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\JobApplication;
use App\Models\JobRequirement;
use App\Models\Qualification;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Employee requirement management (Module 2-C). */
class JobController extends Controller
{
    public function index()
    {
        return view('company.jobs.index', [
            'jobs' => $this->company()->jobs()->withCount('applications')->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('company.jobs.form', $this->formData(new JobRequirement(['vacancies' => 1, 'employment_type' => 'full_time', 'status' => 'active'])));
    }

    public function store(Request $request)
    {
        $this->company()->jobs()->create($this->validated($request));

        return redirect()->route('company.jobs.index')->with('success', 'Employee requirement posted.');
    }

    public function edit(JobRequirement $job)
    {
        $this->authorizeJob($job);

        return view('company.jobs.form', $this->formData($job));
    }

    public function update(Request $request, JobRequirement $job)
    {
        $this->authorizeJob($job);
        $job->update($this->validated($request));

        return redirect()->route('company.jobs.index')->with('success', 'Employee requirement updated.');
    }

    public function destroy(JobRequirement $job)
    {
        $this->authorizeJob($job);
        $job->delete();

        return back()->with('success', 'Employee requirement deleted.');
    }

    public function applications(JobRequirement $job)
    {
        $this->authorizeJob($job);

        return view('company.jobs.applications', [
            'job' => $job,
            'applications' => $job->applications()->with('candidate.educations.qualification')->latest()->paginate(20),
            'shortlistedIds' => $this->company()->shortlists()->pluck('candidate_profile_id')->all(),
        ]);
    }

    public function updateApplication(Request $request, JobApplication $application)
    {
        $this->authorizeJob($application->job);
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))]]);

        if ($application->status !== $data['status']) {
            $application->update($data);
            $application->candidate->user->notify(new ApplicationStatusChanged($application));
        }

        // Shortlisting an applicant also adds them to the company's shortlisted candidate records.
        if ($data['status'] === 'shortlisted') {
            $this->company()->shortlists()->firstOrCreate(
                ['candidate_profile_id' => $application->candidate_profile_id],
                ['job_requirement_id' => $application->job_requirement_id]
            );
        }

        return back()->with('success', 'Application status updated.');
    }

    private function authorizeJob(JobRequirement $job): void
    {
        abort_unless($job->company_id === $this->company()->id, 403);
    }

    private function formData(JobRequirement $job): array
    {
        return [
            'job' => $job,
            'qualifications' => Qualification::active()->get(),
            'designations' => Designation::active()->pluck('name'),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'job_title' => ['required', 'string', 'max:150'],
            'department' => ['required', 'string', 'max:100'],
            'qualification_id' => ['required', 'exists:qualifications,id'],
            'min_experience' => ['required', 'numeric', 'min:0', 'max:50'],
            'max_experience' => ['required', 'numeric', 'gte:min_experience', 'max:50'],
            'skills' => ['required', 'string', 'max:1000'],
            'industry_experience' => ['nullable', 'string', 'max:190'],
            'job_location' => ['required', 'string', 'max:150'],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'vacancies' => ['required', 'integer', 'min:1', 'max:1000'],
            'job_description' => ['required', 'string', 'max:10000'],
            'employment_type' => ['required', Rule::in(array_keys(JobRequirement::EMPLOYMENT_TYPES))],
            'status' => ['required', Rule::in(['active', 'closed'])],
        ]);

        return $data;
    }
}
