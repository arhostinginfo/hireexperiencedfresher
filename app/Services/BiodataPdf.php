<?php

namespace App\Services;

use App\Models\CandidateProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Generates the candidate biodata (resume) PDF from the entered profile data. */
class BiodataPdf
{
    public static function data(CandidateProfile $profile): array
    {
        $profile->loadMissing('educations.qualification', 'preferredIndustry', 'user');

        $photo = null;
        if ($profile->photo_path && Storage::disk('local')->exists($profile->photo_path)) {
            $mime = Storage::disk('local')->mimeType($profile->photo_path);
            $photo = 'data:' . $mime . ';base64,' . base64_encode(Storage::disk('local')->get($profile->photo_path));
        }

        return ['p' => $profile, 'photo' => $photo];
    }

    public static function download(CandidateProfile $profile)
    {
        $pdf = Pdf::loadView('biodata.template', self::data($profile) + ['forPdf' => true])->setPaper('a4');

        return $pdf->download('Biodata-' . Str::slug($profile->full_name) . '.pdf');
    }
}
