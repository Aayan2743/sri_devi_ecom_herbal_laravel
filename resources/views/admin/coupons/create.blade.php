@extends('admin.layouts.app')

@section('content')
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Create Coupon</h1>

        <a href="{{ route('admin.coupons.index') }}"
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
            Back
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <form method="POST" action="{{ route('admin.coupons.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Coupon Name --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Coupon Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Example: Festival Offer">
                    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Coupon Code --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Coupon Code *</label>
                    <input type="text" name="code" value="{{ old('code') }}"
                           class="w-full border rounded-lg px-3 py-2 uppercase"
                           placeholder="Example: FESTIVE20">
                    @error('code') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full border rounded-lg px-3 py-2"
                              placeholder="Coupon description">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Discount Type --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Discount Type *</label>
                    <select name="discount_type" id="discount_type"
                            class="w-full border rounded-lg px-3 py-2">
                        <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount (₹)</option>
                    </select>
                    @error('discount_type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Discount Value --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Discount Value *</label>
                    <input type="number" step="0.01" min="0.01"
                           name="discount_value" value="{{ old('discount_value') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Example: 20">
                    @error('discount_value') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Minimum Order --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Minimum Order Amount (₹)</label>
                    <input type="number" step="0.01" min="0"
                           name="minimum_order_amount"
                           value="{{ old('minimum_order_amount', 0) }}"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('minimum_order_amount') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Maximum Discount --}}
                <div id="maximum_discount_field">
                    <label class="block text-sm font-medium mb-2">Maximum Discount Amount (₹)</label>
                    <input type="number" step="0.01" min="0.01"
                           name="maximum_discount_amount"
                           value="{{ old('maximum_discount_amount') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Optional">
                    @error('maximum_discount_amount') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Total Usage Limit --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Total Usage Limit</label>
                    <input type="number" min="1" name="usage_limit"
                           value="{{ old('usage_limit') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Leave empty for unlimited">
                    @error('usage_limit') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Per Customer Limit --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Per Customer Usage Limit</label>
                    <input type="number" min="1" name="per_customer_limit"
                           value="{{ old('per_customer_limit') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Leave empty for unlimited">
                    @error('per_customer_limit') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Start Date --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Start Date</label>
                    <input type="datetime-local" name="starts_at"
                           value="{{ old('starts_at') }}"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('starts_at') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Expiry Date --}}
                <div>
                    <label class="block text-sm font-medium mb-2">Expiry Date</label>
                    <input type="datetime-local" name="expires_at"
                           value="{{ old('expires_at') }}"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('expires_at') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Status --}}
                <div class="md:col-span-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                        <span class="text-sm font-medium">Active Coupon</span>
                    </label>
                </div>

            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Coupon
                </button>

                <a href="{{ route('admin.coupons.index') }}"
                   class="px-6 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const discountType = document.getElementById('discount_type');
    const maximumDiscountField = document.getElementById('maximum_discount_field');

    function toggleMaximumDiscount() {
        maximumDiscountField.style.display =
            discountType.value === 'percentage' ? 'block' : 'none';
    }

    discountType.addEventListener('change', toggleMaximumDiscount);
    toggleMaximumDiscount();
});
</script>
@endsection