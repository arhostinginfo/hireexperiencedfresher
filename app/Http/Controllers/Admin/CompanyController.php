<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\IndustryCategory;
use App\Notifications\CompanyStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Manage company registrations; approve / reject company profiles. */
class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        return view('admin.companies.index', [
            'companies' => Company::with('industry:id,name', 'user:id,is_active')
                ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('company_name', 'like', "%{$q}%")->orWhere('contact_email', 'like', "%{$q}%")->orWhere('city', 'like', "%{$q}%")))
                ->when($request->input('status'), fn ($query, $v) => $query->where('status', $v))
                ->withCount('jobs')
                ->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function show(Company $company)
    {
        return view('admin.companies.show', ['company' => $company->load('industry', 'user')->loadCount('jobs')]);
    }

    public function edit(Company $company)
    {
        return view('admin.companies.edit', [
            'company' => $company,
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:190'],
            'industry_category_id' => ['required', 'exists:industry_categories,id'],
            'company_type' => ['required', Rule::in(Company::TYPES)],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:190'],
            'contact_person' => ['required', 'string', 'max:120'],
            'mobile' => ['required', 'regex:/^[6-9]\d{9}$/', Rule::unique('users', 'mobile')->ignore($company->user_id)],
            'profile' => ['required', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }
        $data['contact_mobile'] = $data['mobile'];
        $company->update(collect($data)->except(['mobile', 'logo'])->all());
        $company->user->update(['mobile' => $data['mobile']]);

        return redirect()->route('admin.companies.show', $company)->with('success', 'Company updated.');
    }

    public function approve(Company $company)
    {
        $company->update(['status' => 'approved', 'rejection_reason' => null]);
        $company->user->notify(new CompanyStatusChanged($company));

        return back()->with('success', $company->company_name . ' approved.');
    }

    public function reject(Request $request, Company $company)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:255']]);
        $company->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason'], 'is_featured' => false]);
        $company->user->notify(new CompanyStatusChanged($company));

        return back()->with('success', $company->company_name . ' rejected.');
    }

    public function feature(Company $company)
    {
        $company->update(['is_featured' => ! $company->is_featured]);

        return back()->with('success', 'Featured status updated.');
    }

    public function toggle(Company $company)
    {
        $company->user->update(['is_active' => ! $company->user->is_active]);

        return back()->with('success', 'Company login ' . ($company->user->is_active ? 'activated' : 'deactivated') . '.');
    }

    public function destroy(Company $company)
    {
        if ($company->logo_path) {
            Storage::disk('public')->delete($company->logo_path);
        }
        $company->user->delete();

        return redirect()->route('admin.companies.index')->with('success', 'Company deleted.');
    }
}
