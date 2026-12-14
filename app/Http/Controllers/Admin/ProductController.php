<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ProductController extends Controller
{
    public function index_OLLD(Request $request)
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

    public function index(Request $request)
    {
        $search = $request->input('search');

        // Product listing with eager loading to prevent N+1 queries.
        $products = Product::query()
            ->with([
                'category:id,name',
                'brand:id,name',
                'images:id,product_id,image_path,is_primary,sort_order',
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

        // Dashboard statistics (independent of listing filters).
        $stats = Product::query()
            ->selectRaw('
            COUNT(*) as total_products,
            COALESCE(SUM(
                CASE
                    WHEN product_type = "simple"
                        AND stock_quantity > 0
                    THEN 1 ELSE 0
                END
            ), 0) as in_stock_products,
            COALESCE(SUM(
                CASE
                    WHEN product_type = "simple"
                        AND stock_quantity > 0
                        AND stock_quantity <= 10
                    THEN 1 ELSE 0
                END
            ), 0) as low_stock_products,
            COALESCE(SUM(
                CASE
                    WHEN product_type = "simple"
                    THEN purchase_cost * stock_quantity
                    ELSE 0
                END
            ), 0) as inventory_value
        ')
            ->first();

        $totalProducts    = (int) $stats->total_products;
        $inStockProducts  = (int) $stats->in_stock_products;
        $lowStockProducts = (int) $stats->low_stock_products;
        $inventoryValue   = (float) $stats->inventory_value;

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
            'search',
            'totalProducts',
            'inStockProducts',
            'lowStockProducts',
            'inventoryValue'
        ));
    }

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

    public function store(Request $request, ImageService $imageService)
    {
        $validated = $this->validateProduct($request);

        $storedPaths = [];

        try {
            $product = DB::transaction(function () use (
                $validated,
                $request,
                $imageService,
                &$storedPaths
            ) {
                $product = Product::create([
                     ...$validated,

                    'slug'              => $this->uniqueSlug($validated['name']),

                    'sku'               => $validated['sku'] ?: null,
                    'hsn_code'          => $validated['hsn_code'] ?: null,
                    'sale_price'        => $validated['sale_price'] ?? null,
                    'purchase_cost'     => $validated['product_type'] === 'simple'
                        ? ($validated['purchase_cost'] ?? null)
                        : null,

                    'brand_id'          => $validated['brand_id'] ?: null,
                    'category_id'       => $validated['category_id'] ?: null,

                    'short_description' => $validated['short_description'] ?: null,
                    'description'       => $validated['description'] ?: null,
                    'seo_title'         => $validated['seo_title'] ?: null,
                    'meta_description'  => $validated['meta_description'] ?: null,
                    'seo_tags'          => $validated['seo_tags'] ?? [],

                    'is_featured'       => $request->boolean('is_featured'),
                    'is_active'         => $request->boolean('is_active'),
                    'tax_inclusive'     => $request->boolean('tax_inclusive'),
                    'video_url'         => ! empty($validated['video_url'])
                        ? trim($validated['video_url'])
                        : null,

                    'stock_quantity'    => $validated['product_type'] === 'simple'
                        ? (int) ($validated['stock_quantity'] ?? 0)
                        : 0,

                    'manage_stock'      => $validated['product_type'] === 'simple'
                        ? $request->boolean('manage_stock')
                        : false,
                ]);

                $this->saveProductImages(
                    $request,
                    $product,
                    $imageService,
                    $storedPaths
                );

                return $product;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $imageService->delete($path, 'public');
            }

            throw $exception;
        }

        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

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

        $product->load([
            'images' => fn($query) => $query->orderBy('sort_order'),
        ]);

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'brands'
        ));
    }

    public function update(
        Request $request,
        Product $product,
        ImageService $imageService
    ) {
        $validated = $this->validateProduct($request, $product);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $product,
                $imageService,
                &$storedPaths
            ) {
                $product->update([
                     ...$validated,

                    'slug'              => $this->uniqueSlug(
                        $validated['name'],
                        $product->id
                    ),

                    'sku'               => $validated['sku'] ?: null,
                    'hsn_code'          => $validated['hsn_code'] ?: null,
                    'sale_price'        => $validated['sale_price'] ?? null,
                    'purchase_cost'     => $validated['product_type'] === 'simple'
                        ? ($validated['purchase_cost'] ?? null)
                        : null,

                    'brand_id'          => $validated['brand_id'] ?: null,
                    'category_id'       => $validated['category_id'] ?: null,

                    'short_description' => $validated['short_description'] ?: null,
                    'description'       => $validated['description'] ?: null,
                    'seo_title'         => $validated['seo_title'] ?: null,
                    'meta_description'  => $validated['meta_description'] ?: null,
                    'seo_tags'          => $validated['seo_tags'] ?? [],

                    'is_featured'       => $request->boolean('is_featured'),
                    'is_active'         => $request->boolean('is_active'),
                    'tax_inclusive'     => $request->boolean('tax_inclusive'),

                    'video_url' => !empty($validated['video_url'])
    ? trim($validated['video_url'])
    : null,

                    'stock_quantity'    => $validated['product_type'] === 'simple'
                        ? (int) ($validated['stock_quantity'] ?? 0)
                        : 0,

                    'manage_stock'      => $validated['product_type'] === 'simple'
                        ? $request->boolean('manage_stock')
                        : false,
                ]);

                // New uploads are appended. Existing images are preserved.
                $this->saveProductImages(
                    $request,
                    $product,
                    $imageService,
                    $storedPaths
                );
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $imageService->delete($path, 'public');
            }

            throw $exception;
        }

        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        Cache::forget('home_categories_with_products');

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Validate product fields and uploaded images.
     */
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

            'video_url'         => [
                'nullable',
                'url',
                'max:2048',
            ],

            'category_id'       => [
                'nullable',
                'integer',
                'exists:categories,id',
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

            'stock_quantity'    => [
                'required_if:product_type,simple',
                'nullable',
                'integer',
                'min:0',
            ],

            'manage_stock'      => ['nullable', 'boolean'],

            'price'             => [
                Rule::requiredIf(
                    $request->input('product_type') === 'simple'
                ),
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

            'purchase_cost'     => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'tax_rate'          => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'short_description' => ['nullable', 'string', 'max:20000'],
            'description'       => ['nullable', 'string', 'max:100000'],

            'seo_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'  => ['nullable', 'string', 'max:500'],

            'seo_tags'          => ['nullable', 'array'],
            'seo_tags.*'        => [
                'required',
                'string',
                'max:100',
                'distinct',
            ],

            'images'            => ['nullable', 'array', 'max:10'],
            'images.*'          => [
                'required',
                'image',
                'mimes:webp',
                'max:5120',
            ],

            'sort_order'        => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * Store cropped WebP images in the existing product_images table.
     */
    private function saveProductImages(
        Request $request,
        Product $product,
        ImageService $imageService,
        array &$storedPaths
    ): void {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimaryImage = $product->images()
            ->where('is_primary', true)
            ->exists();

        $nextSortOrder = (int) (
            $product->images()->max('sort_order') ?? -1
        ) + 1;

        foreach ($request->file('images') as $index => $file) {
            $path = $imageService->store(
                $file,
                'products/' . $product->id,
                'public',
                85
            );

            $storedPaths[] = $path;

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text'   => $product->name,
                'is_primary' => ! $hasPrimaryImage && $index === 0,
                'sort_order' => $nextSortOrder + $index,
            ]);

            if (! $hasPrimaryImage) {
                $hasPrimaryImage = true;
            }
        }
    }

    private function uniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug     = $baseSlug;
        $counter  = 1;

        while (
            Product::where('slug', $slug)
            ->when(
                $ignoreId,
                fn($query) => $query->where('id', '!=', $ignoreId)
            )
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}