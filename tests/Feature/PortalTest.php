<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobRequirement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seed(\Database\Seeders\DemoDataSeeder::class);
        Notification::fake();
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/jobs', '/fresher-jobs', '/experienced-jobs', '/companies', '/about-us', '/contact-us', '/sitemap.xml',
                  '/candidate/register', '/company/register', '/candidate/login', '/company/login', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
        $job = JobRequirement::first();
        $this->get(route('jobs.show', $job))->assertOk()->assertSee($job->job_title);
        $this->get(route('companies.show', $job->company))->assertOk();
    }

    public function test_job_search_filters(): void
    {
        $this->get('/jobs?designation=CNC&location=Chennai')->assertOk()->assertSee('CNC Operator')->assertDontSee('Rajkot');
        // Fresher listing contains only jobs with zero minimum experience
        $this->get('/fresher-jobs')->assertOk()->assertSee('Graduate Engineer Trainee')
            ->assertViewHas('jobs', fn ($jobs) => $jobs->count() > 0 && $jobs->every(fn ($j) => $j->min_experience <= 0));
        $this->get('/experienced-jobs')->assertOk()
            ->assertViewHas('jobs', fn ($jobs) => $jobs->count() > 0 && $jobs->every(fn ($j) => $j->min_experience > 0));
    }

    public function test_candidate_registration_and_email_password_login(): void
    {
        $this->post('/candidate/register', [
            'name' => 'Test Candidate', 'mobile' => '9123456780', 'email' => 'new@demo.test',
            'password' => 'Secret123', 'password_confirmation' => 'Secret123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('candidate_profiles', ['full_name' => 'Test Candidate']);
        $this->get(route('candidate.dashboard'))->assertRedirect(route('verification.notice')); // must verify email

        auth()->logout();
        $this->post('/candidate/login', ['email' => 'candidate@demo.test', 'password' => 'Password@123'])
            ->assertRedirect(route('candidate.dashboard'));
    }

    public function test_role_based_access(): void
    {
        $candidate = User::where('email', 'candidate@demo.test')->first();
        $this->actingAs($candidate)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($candidate)->get('/company/dashboard')->assertForbidden();
        // A candidate cannot log in through the company login form
        auth()->logout();
        $this->post('/company/login', ['email' => 'candidate@demo.test', 'password' => 'Password@123'])->assertSessionHasErrors('email');
    }

    public function test_candidate_applies_and_downloads_biodata(): void
    {
        $user = User::where('email', 'candidate@demo.test')->first();
        $job = JobRequirement::first();

        $this->actingAs($user)->get(route('candidate.biodata.preview'))->assertOk()->assertSee('Rahul Patil');
        $this->actingAs($user)->get(route('candidate.biodata.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($user)->post(route('candidate.jobs.apply', $job))->assertRedirect();
        $this->assertDatabaseHas('job_applications', ['job_requirement_id' => $job->id, 'status' => 'applied']);
        $this->actingAs($user)->post(route('candidate.saved.job', $job));
        $this->assertDatabaseHas('saved_jobs', ['job_requirement_id' => $job->id]);
    }

    public function test_company_posts_job_searches_and_shortlists(): void
    {
        $companyUser = User::where('email', 'company1@demo.test')->first();
        $candidate = CandidateProfile::first();

        $this->actingAs($companyUser)->post(route('company.jobs.store'), [
            'job_title' => 'Tool Room Engineer', 'department' => 'Tool Room', 'qualification_id' => 1,
            'min_experience' => 2, 'max_experience' => 6, 'skills' => 'Die design, EDM', 'job_location' => 'Pune',
            'vacancies' => 2, 'job_description' => 'Maintain press tools.', 'employment_type' => 'full_time', 'status' => 'active',
        ])->assertRedirect(route('company.jobs.index'));

        $this->actingAs($companyUser)->get(route('company.candidates.index', ['skills' => 'PPAP']))->assertOk()->assertSee($candidate->full_name);
        $this->actingAs($companyUser)->get(route('company.candidates.pdf', $candidate))->assertOk();
        $this->actingAs($companyUser)->post(route('company.shortlist.store', $candidate))->assertRedirect();
        $shortlist = $companyUser->company->shortlists()->first();
        $this->actingAs($companyUser)->post(route('company.shortlist.contact', $shortlist), ['subject' => 'Interview', 'message' => 'Come on Monday'])->assertRedirect();
        Notification::assertSentTo($candidate->user, \App\Notifications\CandidateContacted::class);
    }

    public function test_pending_company_cannot_post_jobs_until_admin_approves(): void
    {
        $company = Company::first();
        $company->update(['status' => 'pending']);
        $this->actingAs($company->user)->get(route('company.jobs.create'))->assertRedirect(route('company.dashboard'));
        $this->get(route('companies.show', $company))->assertNotFound();

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->patch(route('admin.companies.approve', $company))->assertRedirect();
        $this->assertSame('approved', $company->fresh()->status);
        Notification::assertSentTo($company->user, \App\Notifications\CompanyStatusChanged::class);
    }

    public function test_admin_dashboard_and_management_pages(): void
    {
        $admin = User::where('role', 'admin')->first();
        foreach (['admin.dashboard', 'admin.candidates.index', 'admin.companies.index', 'admin.jobs.index', 'admin.applications.index',
                  'admin.categories.index', 'admin.banners.index', 'admin.pages.index', 'admin.settings'] as $r) {
            $this->actingAs($admin)->get(route($r))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.masters.index', 'qualifications'))->assertOk();
        $this->actingAs($admin)->get(route('admin.masters.index', 'designations'))->assertOk();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertSee('Active vacancies');
    }

    public function test_company_updates_application_status_and_candidate_is_notified(): void
    {
        $candidate = CandidateProfile::first();
        $job = JobRequirement::first();
        $app = JobApplication::create(['job_requirement_id' => $job->id, 'candidate_profile_id' => $candidate->id]);

        $this->actingAs($job->company->user)->patch(route('company.applications.update', $app), ['status' => 'shortlisted'])->assertRedirect();
        $this->assertSame('shortlisted', $app->fresh()->status);
        Notification::assertSentTo($candidate->user, \App\Notifications\ApplicationStatusChanged::class);
    }

    public function test_structured_data_and_sitemap_are_valid(): void
    {
        $job = \App\Models\JobRequirement::firstOrFail();

        foreach ([route('home'), route('jobs.show', $job)] as $url) {
            preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->get($url)->assertOk()->getContent(), $m);
            $this->assertSame('https://schema.org', json_decode(trim($m[1] ?? ''), true)['@context'] ?? null, $url);
        }
        $this->assertNotFalse(simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent()));
    }
}
