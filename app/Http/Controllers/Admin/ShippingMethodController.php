<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    public function index()
    {
        $shippingMethods = ShippingMethod::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.shipping-methods.index', compact('shippingMethods'));
    }

    public function create()
    {
        return view('admin.shipping-methods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'code'       => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:shipping_methods,code',
            ],
            'type'       => ['required', 'in:api,manual'],
            'provider'   => [
                'nullable',
                'required_if:type,api',
                'string',
                'max:100',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        ShippingMethod::create([
            'name'       => $validated['name'],
            'code'       => strtolower($validated['code']),
            'type'       => $validated['type'],
            'provider'   => $validated['type'] === 'api'
                ? strtolower($validated['provider'])
                : null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.shipping-methods.index')
            ->with('success', 'Shipping method created successfully.');
    }
    public function edit(ShippingMethod $shippingMethod)
    {
        return view('admin.shipping-methods.edit', compact('shippingMethod'));
    }

    public function update(Request $request, ShippingMethod $shippingMethod)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],

            'code'       => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:shipping_methods,code,' . $shippingMethod->id,
            ],

            'type'       => ['required', 'in:api,manual'],

            'provider'   => [
                'nullable',
                'required_if:type,api',
                'string',
                'max:100',
            ],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active'  => ['nullable', 'boolean'],
        ]);

        $shippingMethod->update([
            'name'       => $validated['name'],
            'code'       => strtolower($validated['code']),
            'type'       => $validated['type'],
            'provider'   => $validated['type'] === 'api'
                ? strtolower($validated['provider'])
                : null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.shipping-methods.index')
            ->with('success', 'Shipping method updated successfully.');
    }

    public function toggleStatus(ShippingMethod $shippingMethod)
    {
        $shippingMethod->update([
            'is_active' => ! $shippingMethod->is_active,
        ]);

        $message = $shippingMethod->is_active
            ? 'Shipping method activated successfully.'
            : 'Shipping method deactivated successfully.';

        return redirect()
            ->route('admin.shipping-methods.index')
            ->with('success', $message);
    }
}
