<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\IndustryCategory;
use App\Models\User;
use App\Notifications\RegistrationSuccessful;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CompanyRegisterController extends Controller
{
    public function show()
    {
        return view('auth.register-company', [
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:190'],
            'industry_category_id' => ['required', 'exists:industry_categories,id'],
            'company_type' => ['required', Rule::in(Company::TYPES)],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:190', 'regex:/^(https?:\/\/)?([\w-]+\.)+[\w-]+(\/.*)?$/i'],
            'contact_person' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:users,mobile'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'profile' => ['required', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['mobile.regex' => 'Enter a valid 10-digit Indian mobile number.']);

        $user = DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['contact_person'],
                'email' => $data['email'],
                'mobile' => $data['mobile'],
                'password' => $data['password'],
                'role' => User::ROLE_COMPANY,
            ]);

            Company::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'industry_category_id' => $data['industry_category_id'],
                'company_type' => $data['company_type'],
                'address' => $data['address'],
                'city' => $data['city'],
                'state' => $data['state'],
                'website' => $data['website'] ?? null,
                'contact_person' => $data['contact_person'],
                'contact_mobile' => $data['mobile'],
                'contact_email' => $data['email'],
                'profile' => $data['profile'],
                'logo_path' => $request->file('logo')?->store('logos', 'public'),
                'status' => 'pending',
            ]);

            return $user;
        });

        event(new Registered($user));
        $user->notify(new RegistrationSuccessful());
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
