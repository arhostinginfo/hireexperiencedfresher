<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Manage website content (About Us, Contact Us) and site settings. */
class ContentController extends Controller
{
    public const SETTING_KEYS = [
        'hero_subtitle' => 'Home page hero text',
        'contact_email' => 'Contact email',
        'contact_phone' => 'Contact phone',
        'contact_address' => 'Contact address',
    ];

    public function pages()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('title')->get()]);
    }

    public function editPage(Page $page)
    {
        return view('admin.pages.edit', ['page' => $page]);
    }

    public function updatePage(Request $request, Page $page)
    {
        $page->update($request->validate([
            'title' => ['required', 'string', 'max:150'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:50000'],
        ]));

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function settings()
    {
        return view('admin.settings', [
            'keys' => self::SETTING_KEYS,
            'values' => collect(self::SETTING_KEYS)->map(fn ($l, $k) => Setting::get($k)),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $rules = collect(self::SETTING_KEYS)->map(fn () => ['nullable', 'string', 'max:500'])->all();
        $rules['contact_email'] = ['nullable', 'email'];
        Setting::put($request->validate($rules));

        return back()->with('success', 'Settings saved.');
    }
}
