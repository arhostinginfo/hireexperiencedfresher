<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Designation;
use App\Models\IndustryCategory;
use App\Models\Page;
use App\Models\Qualification;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The fallback login below is public, so it must never be created on a live site
        if (app()->isProduction() && (! env('ADMIN_EMAIL') || ! env('ADMIN_PASSWORD'))) {
            throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding production.');
        }

        // Manufacturing industry classification (section 5)
        $industries = [
            'Automobile & Auto Components',
            'Sheet Metal & Press Shop',
            'Fabrication & Welding',
            'Plastic Injection Moulding',
            'Machine Shop & CNC',
            'Casting & Foundry',
            'Forging',
            'Electrical & Electronics Manufacturing',
            'Industrial Machinery',
            'Tool Room & Die Manufacturing',
            'Packaging Manufacturing',
            'Chemical & Process Manufacturing',
            'Engineering & Industrial Products',
        ];
        foreach ($industries as $i => $name) {
            IndustryCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'sort_order' => $i + 1]);
        }

        foreach ([
            'ITI', 'Diploma in Mechanical Engineering', 'Diploma in Electrical Engineering', 'Diploma in Automobile Engineering',
            'B.E. / B.Tech - Mechanical', 'B.E. / B.Tech - Production', 'B.E. / B.Tech - Electrical', 'B.E. / B.Tech - Electronics',
            'B.E. / B.Tech - Automobile', 'B.E. / B.Tech - Chemical', 'M.E. / M.Tech', 'B.Sc', 'B.Com', 'BBA', 'MBA', 'HSC', 'SSC',
        ] as $q) {
            Qualification::firstOrCreate(['name' => $q]);
        }

        foreach ([
            'Graduate Engineer Trainee', 'Diploma Engineer Trainee', 'Production Engineer', 'Production Supervisor',
            'Quality Engineer', 'Quality Inspector', 'Purchase Executive', 'Stores Executive', 'Maintenance Engineer',
            'CNC Operator', 'CNC Programmer', 'VMC Operator', 'Tool Room Engineer', 'Design Engineer', 'Welder',
            'Fitter', 'HR Executive', 'Accounts Executive', 'Plant Head', 'Production Manager', 'Quality Manager',
        ] as $d) {
            Designation::firstOrCreate(['name' => $d]);
        }

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@experiencedfreshers.test')],
            [
                'name' => 'Portal Administrator',
                'password' => env('ADMIN_PASSWORD', 'Admin@12345'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        Page::firstOrCreate(['slug' => 'about-us'], [
            'title' => 'About Us',
            'meta_description' => 'ExperiencedFreshers.com is a job portal dedicated exclusively to manufacturing companies, fresher and experienced professionals.',
            'content' => '<p>ExperiencedFreshers.com connects manufacturing companies with fresher and experienced candidates across production, quality, purchase, stores, maintenance, CNC, tool room and other plant functions.</p><p>Candidates build a professional biodata in minutes, search manufacturing companies and jobs, and track their applications. Companies post employee requirements, search candidates and shortlist the right people for their plants.</p>',
        ]);
        Page::firstOrCreate(['slug' => 'contact-us'], [
            'title' => 'Contact Us',
            'meta_description' => 'Contact the ExperiencedFreshers.com team.',
            'content' => '<p>For candidate or company support, reach us using the details below.</p>',
        ]);

        if (! Setting::where('key', 'contact_email')->exists()) {
            Setting::put([
                'site_name' => 'ExperiencedFreshers.com',
                'contact_email' => 'support@experiencedfreshers.com',
                'contact_phone' => '+91 00000 00000',
                'contact_address' => 'Pune, Maharashtra, India',
                'hero_title' => 'Find your next manufacturing job',
                'hero_subtitle' => 'Jobs for freshers and experienced professionals in automobile, CNC, fabrication, foundry, forging and more.',
            ]);
        }

        if (! Banner::exists()) {
            Banner::create([
                'title' => 'Hiring for your plant?',
                'subtitle' => 'Register your company and post employee requirements for free.',
                'link_url' => '/company/register',
                'sort_order' => 1,
            ]);
        }

        if (app()->environment('local')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
