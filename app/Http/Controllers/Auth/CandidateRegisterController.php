<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\User;
use App\Notifications\RegistrationSuccessful;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

/** Candidate registration using Name, Mobile Number and Email ID. */
class CandidateRegisterController extends Controller
{
    public function show()
    {
        return view('auth.register-candidate');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:users,mobile'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['mobile.regex' => 'Enter a valid 10-digit Indian mobile number.']);

        $user = DB::transaction(function () use ($data) {
            $user = User::create($data + ['role' => User::ROLE_CANDIDATE]);
            CandidateProfile::create([
                'user_id' => $user->id,
                'full_name' => $data['name'],
                'contact_mobile' => $data['mobile'],
                'contact_email' => $data['email'],
            ]);

            return $user;
        });

        event(new Registered($user)); // sends the email verification link
        $user->notify(new RegistrationSuccessful());
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
