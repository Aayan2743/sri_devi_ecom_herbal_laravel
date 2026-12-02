
@extends('layouts.customer')

@section('customer-content')

    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#23452F]">
            Account Details
        </h1>
        <p class="text-sm text-gray-500 mt-2">
            Update your personal information and password.
        </p>
    </div>

    {{-- Profile Information --}}
    <div class="border border-gray-200 rounded-xl overflow-hidden mb-8">

        <div class="px-5 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="font-semibold text-gray-900">
                Profile Information
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Update your name and profile picture.
            </p>
        </div>

        <form action="{{ route('customer.account.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-5 sm:p-6">

            @csrf
            @method('PUT')

            {{-- Existing Cropper Image Editor --}}
{{-- Customer Profile Image Editor --}}
<div data-image-editor data-editor-type="customer">

    <input type="hidden"
           data-image-aspect
           value="1">

    <div class="flex flex-col sm:flex-row sm:items-center gap-5 mb-6">

        <div class="relative w-28 h-28 shrink-0">

            <img
                src="{{ $customer->profile_image
                    ? asset('storage/' . $customer->profile_image)
                    : asset('images/customer-avatar.png') }}"
                alt="Customer profile"
                data-image-preview
                class="w-28 h-28 rounded-full object-cover border-2 border-gray-200"
            >

            <div data-image-placeholder class="hidden"></div>

        </div>

        <div>
            <button type="button"
                    data-image-choose
                    class="px-4 py-2.5 rounded-lg bg-green-50 text-[#24583B] font-semibold text-sm hover:bg-green-100 transition">

                <i class="fa-solid fa-camera mr-2"></i>
                Change Profile Picture

            </button>

            <input
                type="file"
                accept="image/jpeg,image/png,image/webp"
                data-image-input
                class="hidden"
            >

            <input
                type="file"
                name="profile_image"
                data-image-output
                accept="image/webp"
                class="hidden"
            >

            <p class="text-xs text-gray-500 mt-2">
                JPG, PNG or WebP. Maximum 5 MB before cropping.
            </p>

            @error('profile_image')
                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

            {{-- Name --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $customer->name) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#24583B] focus:ring-[#24583B]"
                    placeholder="Enter your full name"
                >

                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

            </div>

            {{-- Email --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    value="{{ $customer->email }}"
                    readonly
                    class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-3 text-gray-500 cursor-not-allowed"
                >

                <p class="text-xs text-gray-400 mt-1">
                    Email address cannot be changed here.
                </p>

            </div>

            {{-- Mobile --}}
            <div class="mb-6">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Mobile Number
                </label>

                <input
                    type="text"
                    value="{{ $customer->mobile }}"
                    readonly
                    class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-3 text-gray-500 cursor-not-allowed"
                >

            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#24583B] text-white font-semibold text-sm hover:bg-[#193E29] transition">

                <i class="fa-solid fa-floppy-disk"></i>
                Save Changes

            </button>

        </form>

    </div>


    {{-- Change Password --}}
    <div class="border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-5 py-4 bg-gray-50 border-b border-gray-200">

            <h2 class="font-semibold text-gray-900">
                Change Password
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Keep your account secure with a strong password.
            </p>

        </div>

        <form action="{{ route('customer.account.password.update') }}"
              method="POST"
              class="p-5 sm:p-6">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Current Password
                </label>

                <input
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#24583B] focus:ring-[#24583B]"
                    placeholder="Enter current password"
                >

                @error('current_password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    New Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#24583B] focus:ring-[#24583B]"
                    placeholder="Enter new password"
                >

                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-6">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#24583B] focus:ring-[#24583B]"
                    placeholder="Confirm new password"
                >

            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#24583B] text-white font-semibold text-sm hover:bg-[#193E29] transition">

                <i class="fa-solid fa-lock"></i>
                Update Password

            </button>

        </form>

    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('customerProfileInput');
    const preview = document.getElementById('customerProfilePreview');

    if (!input || !preview) return;

    input.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Please select JPG, PNG or WebP image.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Maximum image size is 2 MB.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);

    });

});
</script>
@endpush
