<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\CompanyShortlist;
use App\Notifications\CandidateContacted;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Shortlist candidates, maintain shortlisted records and contact them. */
class ShortlistController extends Controller
{
    public function index()
    {
        return view('company.shortlist', [
            'shortlists' => $this->company()->shortlists()
                ->with(['candidate.educations.qualification:id,name', 'job:id,job_title'])
                ->latest()->paginate(20),
            'jobs' => $this->company()->jobs()->pluck('job_title', 'id'),
        ]);
    }

    public function store(Request $request, CandidateProfile $candidate)
    {
        $company = $this->company();
        $data = $request->validate([
            'job_requirement_id' => ['nullable', Rule::exists('job_requirements', 'id')->where('company_id', $company->id)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $company->shortlists()->updateOrCreate(['candidate_profile_id' => $candidate->id], $data);

        return back()->with('success', $candidate->full_name . ' has been shortlisted.');
    }

    public function update(Request $request, CompanyShortlist $shortlist)
    {
        $this->authorizeShortlist($shortlist);
        $shortlist->update($request->validate([
            'job_requirement_id' => ['nullable', Rule::exists('job_requirements', 'id')->where('company_id', $shortlist->company_id)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]));

        return back()->with('success', 'Shortlist record updated.');
    }

    public function destroy(CompanyShortlist $shortlist)
    {
        $this->authorizeShortlist($shortlist);
        $shortlist->delete();

        return back()->with('success', 'Candidate removed from shortlist.');
    }

    public function contact(Request $request, CompanyShortlist $shortlist)
    {
        $this->authorizeShortlist($shortlist);
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $shortlist->candidate->user->notify(new CandidateContacted($shortlist->company, $data['subject'], $data['message']));
        $shortlist->update(['last_contacted_at' => now()]);

        return back()->with('success', 'Your message has been sent to ' . $shortlist->candidate->full_name . ' by email and SMS.');
    }

    private function authorizeShortlist(CompanyShortlist $shortlist): void
    {
        abort_unless($shortlist->company_id === $this->company()->id, 403);
    }
}
