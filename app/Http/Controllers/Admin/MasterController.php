<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\Qualification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manage qualification and designation masters. */
class MasterController extends Controller
{
    private const MODELS = [
        'qualifications' => [Qualification::class, 'Qualification'],
        'designations' => [Designation::class, 'Designation'],
    ];

    public function index(string $type)
    {
        [$model, $label] = self::MODELS[$type];

        return view('admin.masters', ['type' => $type, 'label' => $label, 'items' => $model::orderBy('name')->get()]);
    }

    public function store(Request $request, string $type)
    {
        [$model, $label] = self::MODELS[$type];
        $data = $request->validate(['name' => ['required', 'string', 'max:150', Rule::unique($type, 'name')]]);
        $model::create($data + ['is_active' => true]);

        return back()->with('success', $label . ' added.');
    }

    public function update(Request $request, string $type, int $id)
    {
        [$model, $label] = self::MODELS[$type];
        $item = $model::findOrFail($id);
        $data = $request->validate(['name' => ['required', 'string', 'max:150', Rule::unique($type, 'name')->ignore($id)]]);
        $item->update($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', $label . ' updated.');
    }

    public function destroy(string $type, int $id)
    {
        [$model, $label] = self::MODELS[$type];
        try {
            $model::findOrFail($id)->delete();
        } catch (QueryException) {
            return back()->with('error', $label . ' is in use. Deactivate it instead.');
        }

        return back()->with('success', $label . ' deleted.');
    }
}
