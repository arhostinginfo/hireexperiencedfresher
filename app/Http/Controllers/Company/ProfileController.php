<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\IndustryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Company profile management (Module 2-B). */
class ProfileController extends Controller
{
    public function edit()
    {
        return view('company.profile', [
            'company' => $this->company(),
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $company = $this->company();

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:190'],
            'industry_category_id' => ['required', 'exists:industry_categories,id'],
            'company_type' => ['required', Rule::in(Company::TYPES)],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:190', 'regex:/^(https?:\/\/)?([\w-]+\.)+[\w-]+(\/.*)?$/i'],
            'contact_person' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^[6-9]\d{9}$/', Rule::unique('users', 'mobile')->ignore($company->user_id)],
            'profile' => ['required', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], ['mobile.regex' => 'Enter a valid 10-digit Indian mobile number.']);

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $data['contact_mobile'] = $data['mobile'];
        $company->update(collect($data)->except(['mobile', 'logo'])->all());
        $company->user->update(['name' => $data['contact_person'], 'mobile' => $data['mobile']]);

        return back()->with('success', 'Company profile updated.');
    }
}
