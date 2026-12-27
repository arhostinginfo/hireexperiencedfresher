<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\JobRequirement;
use App\Models\Qualification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manage job postings. */
class JobController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        return view('admin.jobs.index', [
            'jobs' => JobRequirement::with('company:id,company_name,slug,status')
                ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('job_title', 'like', "%{$q}%")->orWhere('job_location', 'like', "%{$q}%")
                    ->orWhereHas('company', fn ($c) => $c->where('company_name', 'like', "%{$q}%"))))
                ->when($request->input('status'), fn ($query, $v) => $query->where('status', $v))
                ->withCount('applications')
                ->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function edit(JobRequirement $job)
    {
        return view('admin.jobs.edit', [
            'job' => $job->load('company'),
            'qualifications' => Qualification::active()->get(),
            'designations' => Designation::active()->pluck('name'),
        ]);
    }

    public function update(Request $request, JobRequirement $job)
    {
        $job->update($request->validate([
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
        ]));

        return redirect()->route('admin.jobs.index')->with('success', 'Job posting updated.');
    }

    public function toggleStatus(JobRequirement $job)
    {
        $job->update(['status' => $job->status === 'active' ? 'closed' : 'active']);

        return back()->with('success', 'Job posting is now ' . $job->status . '.');
    }

    public function destroy(JobRequirement $job)
    {
        $job->delete();

        return back()->with('success', 'Job posting deleted.');
    }
}
