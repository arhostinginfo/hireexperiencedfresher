<?php

namespace App\Http\Controllers;

use App\Models\CandidateCertificate;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function show(Request $request, CandidateProfile $candidate, string $type, ?CandidateCertificate $certificate = null)
    {
        $user = $request->user();
        $allowed = $user->isAdmin()
            || ($user->isCandidate() && $candidate->user_id === $user->id)
            || ($user->isCompany() && $user->company?->isApproved());
        abort_unless($allowed, 403);

        $path = match ($type) {
            'photo' => $candidate->photo_path,
            'resume' => $candidate->resume_path,
            'certificate' => $certificate && $certificate->candidate_profile_id === $candidate->id ? $certificate->file_path : null,
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
