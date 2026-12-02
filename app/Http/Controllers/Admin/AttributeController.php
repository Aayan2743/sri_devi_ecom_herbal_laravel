<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AttributeController extends Controller
{
    // Display attributes
    public function index(Request $request)
    {
        $search = $request->input('search');

        $attributes = Attribute::query()
            ->with(['values' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('value');
            }])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attributes.index', compact(
            'attributes',
            'search'
        ));
    }

    // Show create form
    public function create()
    {
        return view('admin.attributes.create');
    }

    // Save attribute
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:150'],
            'input_type' => ['required', Rule::in(['select', 'text', 'color'])],
            'is_variant' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        Attribute::create([
            'name'       => $validated['name'],
            'slug'       => $this->uniqueSlug($validated['name']),
            'input_type' => $validated['input_type'],
            'is_variant' => $request->boolean('is_variant'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute created successfully.');
    }

    // Show edit form
    public function edit(Attribute $attribute)
    {
        return view('admin.attributes.edit', compact('attribute'));
    }

    // Update attribute
    public function update(Request $request, Attribute $attribute)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:150'],
            'input_type' => ['required', Rule::in(['select', 'text', 'color'])],
            'is_variant' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        $attribute->update([
            'name'       => $validated['name'],
            'slug'       => $this->uniqueSlug($validated['name'], $attribute->id),
            'input_type' => $validated['input_type'],
            'is_variant' => $request->boolean('is_variant'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute updated successfully.');
    }

    // Delete attribute and its values
    public function destroy(Attribute $attribute)
    {
        $attribute->delete();

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute deleted successfully.');
    }

    // Add a value to an attribute

    public function storeValue(Request $request, Attribute $attribute)
    {
        $validated = $request->validate([
            'value'      => ['required', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($validated['value']);

        if ($attribute->values()->where('slug', $slug)->exists()) {
            return back()->withErrors([
                'value' => 'This value already exists for this attribute.',
            ])->withInput();
        }

        $attribute->values()->create([
            'value'      => $validated['value'],
            'slug'       => $slug,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => true,
        ]);

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute value added successfully.');
    }

    // Update an attribute value

    public function updateValue(
        Request $request,
        Attribute $attribute,
        AttributeValue $value
    ) {
        $value = $attribute->values()->findOrFail($value->id);

        $validated = $request->validate([
            'value'      => ['required', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($validated['value']);

        $duplicate = $attribute->values()
            ->where('slug', $slug)
            ->where('id', '!=', $value->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'value' => 'This value already exists for this attribute.',
            ])->withInput();
        }

        $value->update([
            'value'      => $validated['value'],
            'slug'       => $slug,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute value updated successfully.');
    }

    // Delete an attribute value
    public function destroyValue(
        Attribute $attribute,
        AttributeValue $value
    ) {
        $value = $attribute->values()->findOrFail($value->id);
        $value->delete();

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute value deleted successfully.');
    }

    // Generate a unique slug
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug         = Str::slug($name);
        $originalSlug = $slug;
        $counter      = 1;

        while (
            Attribute::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

}
