<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')
            ->withCount('children')
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        $parentCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $editCategory = null;

        if (session()->has('edit_category')) {
            $editCategory = Category::find(session('edit_category'));
        }

        return view('admin.categories.index', compact(
            'categories',
            'parentCategories',
            'editCategory'
        ));
    }

    public function all_categories()
    {
        $categories = Cache::remember('all_categories', 3600, function () {
            return Category::query()
                ->select([
                    'id',
                    'name',
                    'slug',
                    'image',
                    'description',
                    'sort_order',
                ])
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        });

        return view('frontend.categories.index', compact('categories'));
    }

    public function create()
    {
        return redirect()->route('admin.categories.index');
    }

    public function store(Request $request, ImageService $imageService)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'parent_id'   => [
                'nullable',
                'exists:categories,id',
                Rule::notIn([0]),
            ],
            'description' => ['nullable', 'string'],
            'is_active'   => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Category::findOrFail($validated['parent_id']);

            if ($parent->parent_id !== null) {
                return back()->withErrors([
                    'parent_id' => 'Only main categories can be selected as parents.',
                ])->withInput();
            }
        }

        $image = $request->file('image');

        unset($validated['image']);

        if ($image) {
            $validated['image'] = $imageService->store($image, 'categories');
        }

        $validated['slug']       = $this->generateSlug($validated['name']);
        $validated['is_active']  = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Category::create($validated);
        Cache::forget('home_categories');
        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return redirect()
            ->route('admin.categories.index')
            ->with('edit_category', $category->id);
    }

    public function update(Request $request, Category $category, ImageService $imageService)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'parent_id'   => [
                'nullable',
                'exists:categories,id',
                Rule::notIn([$category->id, 0]),
            ],
            'description' => ['nullable', 'string'],
            'is_active'   => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Category::findOrFail($validated['parent_id']);

            if ($parent->parent_id !== null) {
                return back()->withErrors([
                    'parent_id' => 'Only main categories can be selected as parents.',
                ])->withInput();
            }
        }

        $validated['slug'] = $this->generateSlug(
            $validated['name'],
            $category->id
        );

        $validated['is_active']  = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Update image only when a new image is uploaded
        if ($request->hasFile('image')) {

            $oldImage = $category->image;

            $newImage = $imageService->store(
                $request->file('image'),
                'categories'
            );

            $validated['image'] = $newImage;

            // Delete old image after successfully storing new image
            if ($oldImage) {
                $imageService->delete($oldImage);
            }
        }

        $category->update($validated);
        Cache::forget('home_categories');
        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Delete its subcategories first.');
        }

        $category->delete();
        Cache::forget('home_categories');
        Cache::forget('home_categories_with_products');

        return back()->with('success', 'Category deleted successfully.');
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug     = $baseSlug;
        $counter  = 1;

        while (
            Category::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file   = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return back()->with('error', 'Unable to read the CSV file.');
        }

        $headers = fgetcsv($handle);

        if (! $headers) {
            fclose($handle);
            return back()->with('error', 'The CSV file is empty.');
        }

        // Remove UTF-8 BOM and normalize headers
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers    = array_map(
            fn($header) => strtolower(trim($header)),
            $headers
        );

        $requiredHeaders = [
            'name',
            'parent',
            'description',
            'sort_order',
            'is_active',
        ];

        if (array_diff($requiredHeaders, $headers)) {
            fclose($handle);

            return back()->with(
                'error',
                'CSV headers must be: name, parent, description, sort_order, is_active.'
            );
        }

        $created   = 0;
        $failed    = 0;
        $errors    = [];
        $rowNumber = 1;

        // Existing main categories, indexed by lowercase name
        $mainCategories = Category::whereNull('parent_id')
            ->get()
            ->mapWithKeys(fn($category) => [
                Str::lower(trim($category->name)) => $category->id,
            ])
            ->all();

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;

                if (count($row) !== count($headers)) {
                    $failed++;
                    $errors[] = "Row {$rowNumber}: Invalid number of columns.";
                    continue;
                }

                $data = array_combine($headers, $row);

                $name        = trim($data['name'] ?? '');
                $parentName  = trim($data['parent'] ?? '');
                $description = trim($data['description'] ?? '');
                $sortOrder   = trim($data['sort_order'] ?? '0');
                $isActive    = trim($data['is_active'] ?? '1');

                if ($name === '') {
                    $failed++;
                    $errors[] = "Row {$rowNumber}: Category name is required.";
                    continue;
                }

                if (mb_strlen($name) > 150) {
                    $failed++;
                    $errors[] = "Row {$rowNumber}: Category name exceeds 150 characters.";
                    continue;
                }

                if (
                    $sortOrder === '' ||
                    ! ctype_digit($sortOrder)
                ) {
                    $failed++;
                    $errors[] = "Row {$rowNumber}: Display order must be a non-negative integer.";
                    continue;
                }

                if (! in_array($isActive, ['0', '1'], true)) {
                    $failed++;
                    $errors[] = "Row {$rowNumber}: is_active must be 0 or 1.";
                    continue;
                }

                // Resolve parent category
                $parentId = null;

                if ($parentName !== '') {
                    $parentKey = Str::lower($parentName);

                    if (! isset($mainCategories[$parentKey])) {
                        $failed++;
                        $errors[] = "Row {$rowNumber}: Parent category '{$parentName}' was not found. Import its main category first.";
                        continue;
                    }

                    $parentId = $mainCategories[$parentKey];
                }

                // Generate unique slug
                $baseSlug = Str::slug($name);
                $slug     = $baseSlug;
                $counter  = 1;

                while (Category::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $category = Category::create([
                    'name'        => $name,
                    'slug'        => $slug,
                    'parent_id'   => $parentId,
                    'description' => $description ?: null,
                    'sort_order'  => (int) $sortOrder,
                    'is_active'   => $isActive === '1',
                ]);

                $created++;

                // Make newly imported main categories available as parents
                if ($parentId === null) {
                    $mainCategories[Str::lower($name)] = $category->id;
                }
            }

            DB::commit();
            Cache::forget('home_categories');
            Cache::forget('home_categories_with_products');

        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);

            report($e);

            return back()->with(
                'error',
                'Import failed due to a server error. No imported rows were saved.'
            );
        }

        fclose($handle);

        return redirect()
            ->route('admin.categories.index')
            ->with('import_summary', [
                'created' => $created,
                'failed'  => $failed,
                'errors'  => $errors,
            ]);
    }

    // Category-wise products page
    public function show(string $slug)
    {
        // Find active category
        $category = Category::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get active products with images and active variants
        $products = $category->products()
            ->where('products.is_active', true)
            ->with([
                'images',
                'variants' => function ($query) {
                    $query->where('is_active', true)
                        ->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) ASC');
                },
            ])
            ->orderBy('products.sort_order')
            ->orderByDesc('products.id')
            ->paginate(12);

        // Get logged-in customer's wishlist product IDs
        $wishlistProductIds = [];

        if (auth('customer')->check()) {
            $wishlistProductIds = auth('customer')->user()
                ->wishlist()
                ->with('items:id,wishlist_id,product_id')
                ->first()?->items
                ->pluck('product_id')
                ->all() ?? [];
        }

        return view('frontend.categories.show', compact(
            'category',
            'products',
            'wishlistProductIds'
        ));
    }

}
