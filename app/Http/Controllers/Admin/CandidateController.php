<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Services\BiodataPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Manage candidate registrations and profiles. */
class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        return view('admin.candidates.index', [
            'candidates' => CandidateProfile::with('user')
                ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('full_name', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%")->orWhere('mobile', 'like', "%{$q}%"))))
                ->when($request->input('experience_type'), fn ($query, $v) => $query->where('experience_type', $v))
                ->withCount('applications')
                ->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function show(CandidateProfile $candidate)
    {
        return view('admin.candidates.show', BiodataPdf::data($candidate) + [
            'candidate' => $candidate->load('certificates', 'applications.job.company'),
        ]);
    }

    public function pdf(CandidateProfile $candidate)
    {
        return BiodataPdf::download($candidate);
    }

    public function toggle(CandidateProfile $candidate)
    {
        $candidate->user->update(['is_active' => ! $candidate->user->is_active]);

        return back()->with('success', 'Candidate account ' . ($candidate->user->is_active ? 'activated' : 'deactivated') . '.');
    }

    public function destroy(CandidateProfile $candidate)
    {
        Storage::disk('local')->deleteDirectory('candidates/' . $candidate->id);
        $candidate->user->delete(); // cascades to profile, education, applications

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate deleted.');
    }
}
