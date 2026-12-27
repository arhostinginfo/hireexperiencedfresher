<?php

namespace Database\Seeders;

use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\IndustryCategory;
use App\Models\JobRequirement;
use App\Models\Qualification;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Sample companies, jobs and one candidate for local development only.
 * All demo accounts use the password "Password@123".
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Company::exists()) {
            return;
        }

        $ind = IndustryCategory::pluck('id', 'name');
        $be = Qualification::where('name', 'like', 'B.E.%Mechanical')->value('id');
        $dip = Qualification::where('name', 'Diploma in Mechanical Engineering')->value('id');
        $iti = Qualification::where('name', 'ITI')->value('id');

        $companies = [
            ['Precision Auto Components Pvt Ltd', 'Automobile & Auto Components', 'Tier 1', 'Pune', 'Maharashtra', true],
            ['Shakti Forgings Ltd', 'Forging', 'Tier 2', 'Rajkot', 'Gujarat', true],
            ['Apex CNC Machining', 'Machine Shop & CNC', 'Ancillary', 'Chennai', 'Tamil Nadu', true],
            ['Metalform Press Works', 'Sheet Metal & Press Shop', 'Tier 2', 'Aurangabad', 'Maharashtra', false],
        ];

        foreach ($companies as $n => [$name, $industry, $type, $city, $state, $featured]) {
            $user = User::create([
                'name' => 'HR Manager', 'email' => 'company' . ($n + 1) . '@demo.test', 'mobile' => '90000000' . str_pad($n + 1, 2, '0', STR_PAD_LEFT),
                'password' => 'Password@123', 'role' => User::ROLE_COMPANY, 'email_verified_at' => now(),
            ]);
            $company = Company::create([
                'user_id' => $user->id, 'company_name' => $name, 'industry_category_id' => $ind[$industry],
                'company_type' => $type, 'address' => 'Plot ' . (10 + $n) . ', MIDC Industrial Area', 'city' => $city, 'state' => $state,
                'website' => 'www.example.com', 'contact_person' => 'HR Manager', 'contact_mobile' => $user->mobile,
                'contact_email' => $user->email, 'profile' => "$name is a $type manufacturer in the $industry segment.",
                'description' => "$name operates a modern manufacturing plant in $city serving leading OEMs.",
                'status' => 'approved', 'is_featured' => $featured,
            ]);

            $jobs = [
                ['Graduate Engineer Trainee', 'Production', $be, 0, 0, 'Basic manufacturing processes, AutoCAD', 300000, 360000],
                ['Quality Engineer', 'Quality', $dip, 2, 5, 'PPAP, APQP, SPC, MSA, CMM', 450000, 650000],
                ['CNC Operator', 'Production', $iti, 1, 4, 'CNC turning, Fanuc, Siemens, VMC setting', 240000, 360000],
            ];
            foreach ($jobs as [$title, $dept, $qual, $min, $max, $skills, $smin, $smax]) {
                JobRequirement::create([
                    'company_id' => $company->id, 'job_title' => $title, 'department' => $dept, 'qualification_id' => $qual,
                    'min_experience' => $min, 'max_experience' => $max, 'skills' => $skills,
                    'industry_experience' => $industry, 'job_location' => $city, 'salary_min' => $smin, 'salary_max' => $smax,
                    'vacancies' => rand(1, 5), 'employment_type' => 'full_time',
                    'job_description' => "Responsible for $dept activities at our $city plant.\nKey skills: $skills.",
                ]);
            }
        }

        $cUser = User::create([
            'name' => 'Rahul Patil', 'email' => 'candidate@demo.test', 'mobile' => '9876543210',
            'password' => 'Password@123', 'role' => User::ROLE_CANDIDATE, 'email_verified_at' => now(),
        ]);
        $profile = CandidateProfile::create([
            'user_id' => $cUser->id, 'full_name' => 'Rahul Patil', 'dob' => '1999-05-14', 'gender' => 'male',
            'address' => 'Chinchwad', 'city' => 'Pune', 'state' => 'Maharashtra', 'contact_mobile' => '9876543210',
            'contact_email' => 'candidate@demo.test', 'experience_type' => 'experienced',
            'current_company' => 'ABC Engineering', 'current_designation' => 'Quality Engineer', 'total_experience' => 3,
            'technical_skills' => 'PPAP, SPC, MSA, 7 QC Tools', 'software_knowledge' => 'AutoCAD, MS Excel, SAP QM',
            'core_competencies' => 'Root cause analysis, customer complaint handling',
            'manufacturing_skills' => ['Quality', 'Production'], 'current_salary' => 420000, 'expected_salary' => 550000,
            'preferred_location' => 'Pune', 'preferred_industry_id' => $ind['Automobile & Auto Components'],
            'preferred_designation' => 'Quality Engineer',
        ]);
        $profile->educations()->create(['qualification_id' => $be, 'specialization' => 'Mechanical', 'university' => 'Savitribai Phule Pune University', 'passing_year' => 2021]);
    }
}
