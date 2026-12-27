<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

/** Monitor candidate applications. */
class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        return view('admin.applications.index', [
            'applications' => JobApplication::with(['candidate:id,full_name', 'job:id,job_title,slug,company_id', 'job.company:id,company_name,slug'])
                ->when($q, fn ($query) => $query->where(fn ($w) => $w
                    ->whereHas('candidate', fn ($c) => $c->where('full_name', 'like', "%{$q}%"))
                    ->orWhereHas('job', fn ($j) => $j->where('job_title', 'like', "%{$q}%"))
                    ->orWhereHas('job.company', fn ($c) => $c->where('company_name', 'like', "%{$q}%"))))
                ->when($request->input('status'), fn ($query, $v) => $query->where('status', $v))
                ->latest()->paginate(30)->withQueryString(),
            'statusCounts' => JobApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
