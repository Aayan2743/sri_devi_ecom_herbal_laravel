<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductImageController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->select('id', 'name', 'sku')
            ->withCount('images')
            ->orderBy('name')
            ->get();

        $query = ProductImage::query()
            ->with('product:id,name,sku');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $images = $query
            ->orderBy('product_id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->paginate(20)
            ->withQueryString();

        return view('admin.product-images.index', compact(
            'images',
            'products'
        ));
    }

    public function manage(Product $product)
    {
        $product->load([
            'images' => fn($query) => $query
                ->orderByDesc('is_primary')
                ->orderBy('sort_order'),
        ]);

        return view('admin.product-images.manage', compact('product'));
    }

    public function store(
        Request $request,
        Product $product,
        ImageService $imageService
    ) {
        $validated = $request->validate([
            'images'   => ['required', 'array', 'min:1'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $product,
                $request,
                $imageService,
                &$storedPaths
            ) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $imageService->store(
                        $file,
                        'products/' . $product->id,
                        'public',
                        85
                    );

                    $storedPaths[] = $path;

                    $isFirstImage = ! $product->images()->exists()
                        && $index === 0;

                    $product->images()->create([
                        'image_path' => $path,
                        'alt_text'   => $validated['alt_text'] ?? $product->name,
                        'is_primary' => $isFirstImage,
                        'sort_order' => $product->images()->count() + $index,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                $imageService->delete($path);
            }

            throw $exception;
        }
          Cache::forget('home_categories_with_products');

        return back()->with('success', 'Product images uploaded successfully.');
    }

    public function update(
        Request $request,
        Product $product,
        ProductImage $image,
        ImageService $imageService
    ) {
        abort_unless($image->product_id === $product->id, 404);

        $validated = $request->validate([
            'image'      => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'alt_text'   => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $oldPath = $image->image_path;
        $newPath = null;

        if ($request->hasFile('image')) {
            $newPath = $imageService->store(
                $request->file('image'),
                'products/' . $product->id,
                'public',
                85
            );
        }

        $image->update([
            'image_path' => $newPath ?? $oldPath,
            'alt_text'   => $validated['alt_text'] ?? null,
            'sort_order' => $validated['sort_order'],
        ]);

        if ($newPath) {
            $imageService->delete($oldPath);
        }
          Cache::forget('home_categories_with_products');

        return back()->with('success', 'Product image updated successfully.');
    }

    public function setPrimary(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);

            $image->update(['is_primary' => true]);
        });
          Cache::forget('home_categories_with_products');

        return back()->with('success', 'Primary image updated successfully.');
    }

    public function destroy(
        Product $product,
        ProductImage $image,
        ImageService $imageService
    ) {
        abort_unless($image->product_id === $product->id, 404);

        $wasPrimary = $image->is_primary;
        $path       = $image->image_path;

        DB::transaction(function () use ($image, $product, $wasPrimary) {
            $image->delete();

            if ($wasPrimary) {
                $nextImage = $product->images()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();

                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }
        });

        $imageService->delete($path);
  Cache::forget('home_categories_with_products');
        return back()->with('success', 'Product image deleted successfully.');
    }
}