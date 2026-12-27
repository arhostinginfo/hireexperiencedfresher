<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Company;
use App\Models\IndustryCategory;
use App\Models\JobRequirement;
use App\Models\Page;
use App\Models\Qualification;
use App\Models\Designation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $base = JobRequirement::published()->with('company:id,company_name,slug,logo_path,city')->latest();

        return view('public.home', [
            'banners' => Banner::where('is_active', true)->orderBy('sort_order')->get(),
            'industries' => IndustryCategory::active()->topLevel()->orderBy('sort_order')
                ->withCount(['companies' => fn ($q) => $q->approved()])->get(),
            'latestJobs' => (clone $base)->take(8)->get(),
            'fresherJobs' => (clone $base)->fresher()->take(4)->get(),
            'experiencedJobs' => (clone $base)->experienced()->take(4)->get(),
            'featuredCompanies' => Company::approved()->where('is_featured', true)->with('industry:id,name')
                ->withCount(['jobs' => fn ($q) => $q->where('status', 'active')])->take(8)->get(),
            'stats' => [
                'jobs' => JobRequirement::published()->count(),
                'companies' => Company::approved()->count(),
                'vacancies' => (int) JobRequirement::published()->sum('vacancies'),
                'fresher' => JobRequirement::published()->fresher()->count(),
                'experienced' => JobRequirement::published()->experienced()->count(),
            ],
        ]);
    }

    public function jobs(Request $request, ?string $preset = null)
    {
        $filters = $request->only(['company', 'industry', 'designation', 'qualification_id', 'experience', 'skills', 'location', 'salary_min', 'salary_max']);
        if ($preset) {
            $filters['experience'] = $preset;
        }

        $jobs = JobRequirement::published()->search($filters)
            ->with(['company:id,company_name,slug,logo_path,city,industry_category_id', 'company.industry:id,name', 'qualification:id,name'])
            ->latest()->paginate(15)->withQueryString();

        $titles = [
            'fresher' => ['Fresher Jobs in Manufacturing', 'Latest fresher jobs for ITI, Diploma and Engineering graduates in manufacturing companies.'],
            'experienced' => ['Experienced Jobs in Manufacturing', 'Jobs for experienced manufacturing professionals in production, quality, purchase, stores, maintenance and more.'],
        ];
        [$title, $meta] = $titles[$preset] ?? ['Find Manufacturing Jobs', 'Search manufacturing jobs by company, industry, designation, qualification, skills, location and salary.'];

        return view('public.jobs', [
            'jobs' => $jobs,
            'filters' => $filters,
            'preset' => $preset,
            'title' => $title,
            'metaDescription' => $meta,
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
            'qualifications' => Qualification::active()->get(),
            'designations' => Designation::active()->pluck('name'),
        ]);
    }

    public function fresherJobs(Request $request)
    {
        return $this->jobs($request, 'fresher');
    }

    public function experiencedJobs(Request $request)
    {
        return $this->jobs($request, 'experienced');
    }

    public function showJob(JobRequirement $job)
    {
        abort_unless($job->status === 'active' && $job->company->isApproved(), 404);
        $job->load('company.industry', 'qualification');

        $profile = auth()->user()?->candidateProfile;

        return view('public.job-show', [
            'job' => $job,
            'applied' => $profile ? $profile->applications()->where('job_requirement_id', $job->id)->exists() : false,
            'saved' => $profile ? $profile->savedJobs()->where('job_requirement_id', $job->id)->exists() : false,
            'similar' => JobRequirement::published()->where('id', '!=', $job->id)
                ->where(fn ($q) => $q->where('department', $job->department)->orWhere('job_title', $job->job_title))
                ->with('company:id,company_name,slug,logo_path')->take(4)->get(),
        ]);
    }

    public function companies(Request $request)
    {
        $filters = $request->only(['q', 'industry', 'type', 'location']);

        $companies = Company::approved()
            ->when($filters['q'] ?? null, fn ($q, $v) => $q->where('company_name', 'like', "%{$v}%"))
            ->when($filters['industry'] ?? null, function ($q, $v) {
                $cat = IndustryCategory::find($v);
                $q->whereIn('industry_category_id', $cat ? $cat->familyIds() : [$v]);
            })
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('company_type', $v))
            ->when($filters['location'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('city', 'like', "%{$v}%")->orWhere('state', 'like', "%{$v}%")))
            ->with('industry:id,name')
            ->withCount(['jobs' => fn ($q) => $q->where('status', 'active')])
            ->orderByDesc('is_featured')->orderBy('company_name')
            ->paginate(18)->withQueryString();

        return view('public.companies', [
            'companies' => $companies,
            'filters' => $filters,
            'industries' => IndustryCategory::active()->topLevel()->with('children')->orderBy('sort_order')->get(),
        ]);
    }

    public function showCompany(Company $company)
    {
        abort_unless($company->isApproved(), 404);
        $company->load('industry');
        $profile = auth()->user()?->candidateProfile;

        return view('public.company-show', [
            'company' => $company,
            'jobs' => $company->jobs()->where('status', 'active')->with('qualification:id,name')->latest()->get(),
            'saved' => $profile ? $profile->savedCompanies()->where('company_id', $company->id)->exists() : false,
        ]);
    }

    /** Redirects users to the company's official homepage. */
    public function companyWebsite(Company $company)
    {
        abort_unless($company->isApproved() && $company->websiteUrl(), 404);

        return redirect()->away($company->websiteUrl());
    }

    public function about()
    {
        return view('public.page', ['page' => Page::where('slug', 'about-us')->firstOrFail()]);
    }

    public function contact()
    {
        return view('public.contact', ['page' => Page::where('slug', 'contact-us')->firstOrFail()]);
    }

    public function sitemap()
    {
        $content = view('public.sitemap', [
            'jobs' => JobRequirement::published()->latest('updated_at')->get(['slug', 'updated_at']),
            'companies' => Company::approved()->get(['slug', 'updated_at']),
        ])->render();

        // Added here because servers with short_open_tag on read "<?xml" in a Blade view as PHP code
        $content = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $content;

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
