<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Services\BiodataPdf;

/** Automatic biodata generation: preview and PDF download (Module 1-C). */
class BiodataController extends Controller
{
    public function preview()
    {
        $profile = $this->candidate();

        return view('candidate.biodata', BiodataPdf::data($profile) + [
            'ready' => $profile->dob && $profile->educations()->exists(),
        ]);
    }

    public function download()
    {
        $profile = $this->candidate();

        if (! $profile->dob || ! $profile->educations()->exists()) {
            return redirect()->route('candidate.profile.edit')->with('error', 'Please complete your biodata before downloading the PDF.');
        }

        return BiodataPdf::download($profile);
    }
}
