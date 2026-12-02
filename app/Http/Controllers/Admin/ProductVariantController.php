<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    // List all variants
    public function index(Request $request)
    {
        $variants = ProductVariant::query()
            ->with([
                'product:id,name,product_type',
                'attributeValues:id,value',
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('sku', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.product-variants.index', compact('variants'));
    }

    // Show variants for a product
    public function manage(Product $product)
    {
        // abort_unless($product->product_type === 'variable', 404);

        // $product->load([
        //     'variants.attributeValues',
        // ]);

        // $attributes = Attribute::query()
        //     ->where('is_active', true)
        //     ->where('is_variant', true)
        //     ->with(['values' => function ($query) {
        //         $query->where('is_active', true)
        //             ->orderBy('sort_order')
        //             ->orderBy('value');
        //     }])
        //     ->orderBy('sort_order')
        //     ->orderBy('name')
        //     ->get();

        // return view('admin.product-variants.manage', compact(
        //     'product',
        //     'attributes'
        // ));
        abort_unless($product->product_type === 'variable', 404);

        $product->load([
            'variants.attributeValues',
        ]);

        $attributes = Attribute::query()
            ->where('is_active', true)
            ->where('is_variant', true)
            ->with(['values' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('value');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.product-variants.manage', compact(
            'product',
            'attributes'
        ));
    }

    // Create a variant
    public function store(Request $request, Product $product)
    {
        abort_unless($product->product_type === 'variable', 404);

        $validated = $request->validate([
            'name'               => ['nullable', 'string', 'max:200'],
            'sku'                => ['nullable', 'string', 'max:100', 'unique:product_variants,sku'],
            'price'              => ['required', 'numeric', 'min:0'],
            'sale_price'         => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock_quantity'     => ['required', 'integer', 'min:0'],
            'sort_order'         => ['nullable', 'integer', 'min:0'],
            'attribute_values'   => ['required', 'array', 'min:1'],
            'attribute_values.*' => ['required', 'integer', 'distinct', 'exists:attribute_values,id'],
        ]);

        $values = AttributeValue::query()
            ->with('attribute')
            ->whereIn('id', $validated['attribute_values'])
            ->get();

        // Only active variation attributes and values can be assigned.
        if (
            $values->count() !== count($validated['attribute_values']) ||
            $values->contains(fn($value) =>
                ! $value->is_active ||
                ! $value->attribute ||
                ! $value->attribute->is_active ||
                ! $value->attribute->is_variant
            )
        ) {
            return back()->withErrors([
                'attribute_values' => 'Select valid active variation attributes and values.',
            ])->withInput();
        }

        // A variant can have only one value for each attribute.
        if ($values->pluck('attribute_id')->unique()->count() !== $values->count()) {
            return back()->withErrors([
                'attribute_values' => 'Select only one value for each attribute.',
            ])->withInput();
        }

        DB::transaction(function () use ($product, $validated, $values) {
            $variant = $product->variants()->create([
                'name'           => $validated['name'] ?: null,
                'sku'            => $validated['sku'] ?: null,
                'price'          => $validated['price'],
                'sale_price'     => $validated['sale_price'] ?: null,
                'stock_quantity' => $validated['stock_quantity'],
                'manage_stock'   => true,
                'sort_order'     => $validated['sort_order'] ?? 0,
                'is_active'      => true,
            ]);

            foreach ($values as $value) {
                DB::table('product_variant_attribute_values')->insert([
                    'product_variant_id' => $variant->id,
                    'attribute_id'       => $value->attribute_id,
                    'attribute_value_id' => $value->id,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }
        });

        return back()->with('success', 'Product variation created successfully.');
    }

    // Update variant
    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        abort_unless($product->product_type === 'variable', 404);

        $variant = $product->variants()->findOrFail($variant->id);

        $validated = $request->validate([
            'name'               => ['nullable', 'string', 'max:200'],
            'sku'                => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('product_variants', 'sku')->ignore($variant->id),
            ],
            'price'              => ['required', 'numeric', 'min:0'],
            'sale_price'         => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock_quantity'     => ['required', 'integer', 'min:0'],
            'sort_order'         => ['nullable', 'integer', 'min:0'],
            'attribute_values'   => ['required', 'array', 'min:1'],
            'attribute_values.*' => ['required', 'integer', 'distinct', 'exists:attribute_values,id'],
        ]);

        $values = AttributeValue::query()
            ->with('attribute')
            ->whereIn('id', $validated['attribute_values'])
            ->get();

        if (
            $values->count() !== count($validated['attribute_values']) ||
            $values->contains(fn($value) =>
                ! $value->is_active ||
                ! $value->attribute ||
                ! $value->attribute->is_active ||
                ! $value->attribute->is_variant
            ) ||
            $values->pluck('attribute_id')->unique()->count() !== $values->count()
        ) {
            return back()->withErrors([
                'attribute_values' => 'Select one valid value for each variation attribute.',
            ])->withInput();
        }

        DB::transaction(function () use ($variant, $validated, $values) {
            $variant->update([
                'name'           => $validated['name'] ?: null,
                'sku'            => $validated['sku'] ?: null,
                'price'          => $validated['price'],
                'sale_price'     => $validated['sale_price'] ?: null,
                'stock_quantity' => $validated['stock_quantity'],
                'sort_order'     => $validated['sort_order'] ?? 0,
            ]);

            $syncData = [];

            foreach ($values as $value) {
                $syncData[$value->id] = [
                    'attribute_id' => $value->attribute_id,
                ];
            }

            $variant->attributeValues()->sync($syncData);
        });

        return back()->with('success', 'Product variation updated successfully.');
    }

    // Delete variant
    public function destroy(Product $product, ProductVariant $variant)
    {
        $variant = $product->variants()->findOrFail($variant->id);
        $variant->delete();

        return back()->with('success', 'Product variation deleted successfully.');
    }
}
