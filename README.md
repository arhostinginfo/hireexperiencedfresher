# ExperiencedFreshers.com

Job portal exclusively for manufacturing companies, fresher and experienced candidates. Built with Laravel 12, Blade, Bootstrap 5 and MySQL (XAMPP).

## Modules

| Module | Area | Main routes |
|---|---|---|
| Public website | Home, Find Jobs, Search Companies, Fresher Jobs, Experienced Jobs, About Us, Contact Us | `/`, `/jobs`, `/companies`, `/fresher-jobs`, `/experienced-jobs`, `/about-us`, `/contact-us` |
| Module 1 – Candidate Portal | Registration (name, mobile, email), email verification, biodata (all sections), auto biodata preview + PDF, job/company search, apply, application tracking, saved jobs/companies | `/candidate/*` |
| Module 2 – Company Portal | Registration, profile + logo + website redirect, multiple employee requirements, candidate search, biodata view/PDF, shortlisting, contacting candidates | `/company/*` |
| Module 3 – Admin Portal | Candidates, companies (approve/reject), job postings, industry categories & subcategories, qualification & designation masters, applications, content pages, banners, dashboard | `/admin/*` |

Login for all three roles uses **email + password**. New accounts verify their email by a signed link (no OTP).
Companies can post requirements and search candidates once the admin approves their profile.

## Setup (XAMPP on Windows)

1. Database `experiencedfreshers` in MySQL/MariaDB (already created).
2. In the project folder:
   ```
   composer install
   copy .env.example .env      (skip if .env exists)
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```
3. Run: `php artisan serve` and open http://127.0.0.1:8000 —
   or via Apache at http://localhost/job_portal/public

### Default accounts (local only)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@experiencedfreshers.test` (or `ADMIN_EMAIL` in .env) | `Admin@12345` (or `ADMIN_PASSWORD`) |
| Demo candidate | `candidate@demo.test` | `Password@123` |
| Demo companies | `company1@demo.test` … `company4@demo.test` | `Password@123` |

Demo data is seeded only when `APP_ENV=local`. Change the admin password after first login (Admin → Change Password).

## Email and SMS notifications

Sent on: registration, application submitted (candidate + company), application status change, company approved/rejected, company contacting a shortlisted candidate.

* **Email** – set `MAIL_*` in `.env` (SMTP). With `MAIL_MAILER=log` emails (including verification links) go to `storage/logs/laravel.log`.
* **SMS** – `SMS_DRIVER=log` writes SMS to the log. For a live gateway set `SMS_DRIVER=http`, `SMS_GATEWAY_URL`, `SMS_API_KEY`, `SMS_SENDER_ID` and adjust the payload in `app/Channels/SmsChannel.php` to your provider's API.

## Security, SEO and performance

* Role middleware (`role:candidate|company|admin`), email verification, login rate limiting, CSRF, hashed passwords.
* Candidate documents (photo, resume, certificates) are stored privately and served only to the owner, approved companies and admins.
* SEO: clean slugs for jobs and companies, per-page titles/meta descriptions, canonical URLs, JobPosting structured data, `/sitemap.xml`, `robots.txt`.
* Indexed search columns, eager loading and pagination; cached settings and footer categories.

## Tests

```
php artisan test
```

## Future enhancement (as specified)

Multiple professional resume templates – the biodata template lives in `resources/views/biodata/template.blade.php`; additional templates can be added alongside it.
