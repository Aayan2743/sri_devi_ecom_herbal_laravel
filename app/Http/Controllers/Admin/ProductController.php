<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Product listing
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->with([
                'category:id,name',
                'brand:id,name',
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->filled('brand_id'), function ($query) use ($request) {
                $query->where('brand_id', $request->brand_id);
            })
            ->when($request->filled('product_type'), function ($query) use ($request) {
                $query->where('product_type', $request->product_type);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $brands = Brand::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.products.index', compact(
            'products',
            'categories',
            'brands',
            'search'
        ));
    }

    // Create page
    public function create()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        $brands = Brand::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.products.create', compact(
            'categories',
            'brands'
        ));
    }

    // Save product
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        Product::create([
             ...$validated,
            'slug'              => $this->uniqueSlug($validated['name']),
            'sku'               => $validated['sku'] ?: null,
            'hsn_code'          => $validated['hsn_code'] ?: null,
            'sale_price'        => $validated['sale_price'] ?: null,
            'brand_id'          => $validated['brand_id'] ?: null,
            'category_id'       => $validated['category_id'] ?: null,
            'short_description' => $validated['short_description'] ?: null,
            'description'       => $validated['description'] ?: null,
            'seo_title'         => $validated['seo_title'] ?: null,
            'meta_description'  => $validated['meta_description'] ?: null,
            'is_featured'       => $request->boolean('is_featured'),
            'is_active'         => $request->boolean('is_active'),
            'tax_inclusive'     => $request->boolean('tax_inclusive'),
            'stock_quantity'    => $validated['product_type'] === 'simple'
                ? (int) $validated['stock_quantity']
                : 0,

            'manage_stock'      => $validated['product_type'] === 'simple'
                ? $request->boolean('manage_stock')
                : false,
        ]);
        Cache::forget('home_categories_with_products');
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    // Edit page
    public function edit(Product $product)
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        $brands = Brand::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'brands'
        ));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        $product->update([
             ...$validated,
            'slug'              => $this->uniqueSlug($validated['name'], $product->id),
            'sku'               => $validated['sku'] ?: null,
            'hsn_code'          => $validated['hsn_code'] ?: null,
            'sale_price'        => $validated['sale_price'] ?: null,
            'brand_id'          => $validated['brand_id'] ?: null,
            'category_id'       => $validated['category_id'] ?: null,
            'short_description' => $validated['short_description'] ?: null,
            'description'       => $validated['description'] ?: null,
            'seo_title'         => $validated['seo_title'] ?: null,
            'meta_description'  => $validated['meta_description'] ?: null,
            'is_featured'       => $request->boolean('is_featured'),
            'is_active'         => $request->boolean('is_active'),
            'tax_inclusive'     => $request->boolean('tax_inclusive'),

            'stock_quantity'    => $validated['product_type'] === 'simple'
                ? (int) $validated['stock_quantity']
                : 0,

            'manage_stock'      => $validated['product_type'] === 'simple'
                ? $request->boolean('manage_stock')
                : false,
        ]);
        Cache::forget('home_categories_with_products');
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $product->delete();
        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    // Validate product fields
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        $productId = $product?->id;

        return $request->validate([
            'name'              => ['required', 'string', 'max:200'],

            'sku'               => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'hsn_code'          => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9]+$/',
            ],

            'category_id'       => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'stock_quantity'    => [
                'required_if:product_type,simple',
                'nullable',
                'integer',
                'min:0',
            ],

            'manage_stock'      => [
                'nullable',
                'boolean',
            ],

            'brand_id'          => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],

            'product_type'      => [
                'required',
                Rule::in(['simple', 'variable']),
            ],

            'short_description' => ['nullable', 'string', 'max:20000'],
            'description'       => ['nullable', 'string', 'max:100000'],

            'price'             => [
                Rule::requiredIf($request->input('product_type') === 'simple'),
                'nullable',
                'numeric',
                'min:0',
            ],

            'sale_price'        => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'tax_rate'          => ['required', 'numeric', 'min:0', 'max:100'],

            'seo_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'  => ['nullable', 'string', 'max:500'],

            'sort_order'        => ['nullable', 'integer', 'min:0'],
        ]);
    }

    // Generate unique product slug
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug     = $baseSlug;
        $counter  = 1;

        while (
            Product::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
