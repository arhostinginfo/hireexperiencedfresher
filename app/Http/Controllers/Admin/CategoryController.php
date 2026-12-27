<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IndustryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Manage manufacturing industry categories and subcategories. */
class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => IndustryCategory::topLevel()->with(['children' => fn ($q) => $q->withCount('companies')])
                ->withCount('companies')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['name']);
        IndustryCategory::create($data);
        Cache::forget('footer_industries');

        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, IndustryCategory $category)
    {
        $data = $this->validated($request, $category);
        abort_if(($data['parent_id'] ?? null) == $category->id, 422);
        if ($category->children()->exists()) {
            $data['parent_id'] = null; // a category with subcategories stays top-level
        }
        $category->update($data);
        Cache::forget('footer_industries');

        return back()->with('success', 'Category updated.');
    }

    public function destroy(IndustryCategory $category)
    {
        if ($category->companies()->exists()) {
            return back()->with('error', 'This category is used by companies. Deactivate it instead of deleting.');
        }
        $category->delete();
        Cache::forget('footer_industries');

        return back()->with('success', 'Category deleted.');
    }

    private function validated(Request $request, ?IndustryCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => ['nullable', Rule::exists('industry_categories', 'id')->whereNull('parent_id')],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function slug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;
        while (IndustryCategory::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
