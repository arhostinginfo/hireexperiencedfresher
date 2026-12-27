<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\CandidateCertificate;
use App\Models\CandidateProfile;
use App\Models\Designation;
use App\Models\IndustryCategory;
use App\Models\Qualification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Candidate biodata / profile creation and updating (Module 1-B). */
class ProfileController extends Controller
{
    public function edit()
    {
        return view('candidate.profile', [
            'profile' => $this->candidate()->load('educations', 'certificates'),
            'qualifications' => Qualification::active()->get(),
            'designations' => Designation::active()->pluck('name'),
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $profile = $this->candidate();
        $year = (int) date('Y') + 5;

        $data = $request->validate([
            // Personal details
            'full_name' => ['required', 'string', 'max:120'],
            'dob' => ['required', 'date', 'before:-14 years'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'contact_mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'contact_email' => ['required', 'email', 'max:190'],
            // Education (one or more rows)
            'educations' => ['required', 'array', 'min:1'],
            'educations.*.qualification_id' => ['required', 'exists:qualifications,id'],
            'educations.*.specialization' => ['nullable', 'string', 'max:150'],
            'educations.*.university' => ['required', 'string', 'max:190'],
            'educations.*.passing_year' => ['required', 'integer', 'between:1970,' . $year],
            // Experience & employment
            'experience_type' => ['required', Rule::in(['fresher', 'experienced'])],
            'current_company' => ['nullable', 'required_if:experience_type,experienced', 'string', 'max:190'],
            'current_designation' => ['nullable', 'required_if:experience_type,experienced', 'string', 'max:150'],
            'total_experience' => ['nullable', 'required_if:experience_type,experienced', 'numeric', 'min:0', 'max:50'],
            // Skills
            'technical_skills' => ['required', 'string', 'max:1000'],
            'software_knowledge' => ['nullable', 'string', 'max:1000'],
            'core_competencies' => ['nullable', 'string', 'max:1000'],
            'manufacturing_skills' => ['nullable', 'array'],
            'manufacturing_skills.*' => [Rule::in(CandidateProfile::MANUFACTURING_SKILLS)],
            'other_manufacturing_skills' => ['nullable', 'string', 'max:190'],
            // Salary
            'current_salary' => ['nullable', 'integer', 'min:0'],
            'expected_salary' => ['nullable', 'integer', 'min:0'],
            // Preferences
            'preferred_location' => ['nullable', 'string', 'max:190'],
            'preferred_industry_id' => ['nullable', 'exists:industry_categories,id'],
            'preferred_designation' => ['nullable', 'string', 'max:150'],
            // Documents
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ], [
            'dob.before' => 'Please enter a valid date of birth.',
            'contact_mobile.regex' => 'Enter a valid 10-digit mobile number.',
            '*.required_if' => 'This field is required for experienced candidates.',
        ]);

        if ($data['experience_type'] === 'fresher') {
            $data['current_company'] = $data['current_designation'] = null;
            $data['total_experience'] = 0;
            $data['current_salary'] = null;
        }
        $data['manufacturing_skills'] = $data['manufacturing_skills'] ?? [];

        foreach (['photo' => 'photo_path', 'resume' => 'resume_path'] as $input => $column) {
            if ($request->hasFile($input)) {
                if ($profile->{$column}) {
                    Storage::disk('local')->delete($profile->{$column});
                }
                $data[$column] = $request->file($input)->store('candidates/' . $profile->id, 'local');
            }
        }

        DB::transaction(function () use ($profile, $data) {
            $profile->update(collect($data)->except(['educations', 'photo', 'resume'])->all());
            $profile->educations()->delete();
            $profile->educations()->createMany($data['educations']);
            $profile->user->update(['name' => $data['full_name']]);
        });

        return redirect()->route('candidate.biodata.preview')->with('success', 'Your biodata has been saved and generated.');
    }

    public function storeCertificate(Request $request)
    {
        $profile = $this->candidate();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        abort_if($profile->certificates()->count() >= 10, 422, 'You can upload up to 10 certificates.');

        $profile->certificates()->create([
            'title' => $data['title'],
            'file_path' => $request->file('certificate')->store('candidates/' . $profile->id . '/certificates', 'local'),
        ]);

        return back()->with('success', 'Certificate uploaded.');
    }

    public function destroyCertificate(CandidateCertificate $certificate)
    {
        abort_unless($certificate->candidate_profile_id === $this->candidate()->id, 403);
        Storage::disk('local')->delete($certificate->file_path);
        $certificate->delete();

        return back()->with('success', 'Certificate removed.');
    }
}
