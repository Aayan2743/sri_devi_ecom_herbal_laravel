
@extends('admin.layouts.app')

@section('page-heading', 'Add Telecaller')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.telecallers.index') }}"
           class="w-10 h-10 flex items-center justify-center rounded-lg
                  bg-white border border-gray-200 text-gray-600
                  hover:bg-gray-50">
            ←
        </a>

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Add Telecaller
            </h2>
            <p class="text-sm text-gray-500">
                Create a new telecaller account.
            </p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4">
            <p class="font-semibold text-sm mb-2">
                Please correct the following errors:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('admin.telecallers.store') }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-100 shadow-sm">

        @csrf

        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">
                Personal Information
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Enter the telecaller's basic details.
            </p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Name --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Enter full name"
                       class="w-full border border-gray-200 rounded-lg px-4 py-3
                              text-sm focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address <span class="text-red-500">*</span>
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="example@email.com"
                       class="w-full border border-gray-200 rounded-lg px-4 py-3
                              text-sm focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

            {{-- Mobile --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Mobile Number <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="mobile"
                       value="{{ old('mobile') }}"
                       required
                       maxlength="20"
                       placeholder="Enter mobile number"
                       class="w-full border border-gray-200 rounded-lg px-4 py-3
                              text-sm focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

        </div>

        {{-- Login Information --}}
        <div class="px-6 py-5 border-y border-gray-100 bg-gray-50">
            <h3 class="font-semibold text-gray-800">
                Login Information
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                These credentials will be used by the telecaller to log in.
            </p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password <span class="text-red-500">*</span>
                </label>

                <input type="password"
                       name="password"
                       required
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Minimum 8 characters"
                       class="w-full border border-gray-200 rounded-lg px-4 py-3
                              text-sm focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm Password <span class="text-red-500">*</span>
                </label>

                <input type="password"
                       name="password_confirmation"
                       required
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Re-enter password"
                       class="w-full border border-gray-200 rounded-lg px-4 py-3
                              text-sm focus:ring-2 focus:ring-green-600
                              focus:border-green-600 outline-none">
            </div>

        </div>

        {{-- Account Status --}}
        <div class="px-6 py-5 border-y border-gray-100 bg-gray-50">
            <h3 class="font-semibold text-gray-800">
                Account Settings
            </h3>
        </div>

        <div class="p-6">

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Account Status
            </label>

            <select name="is_active"
                    required
                    class="w-full md:w-1/2 border border-gray-200 rounded-lg
                           px-4 py-3 text-sm focus:ring-2
                           focus:ring-green-600 outline-none">

                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

            <p class="text-xs text-gray-500 mt-2">
                Inactive telecallers cannot access their dashboard.
            </p>

        </div>

        {{-- Footer Buttons --}}
        <div class="px-6 py-5 bg-gray-50 border-t border-gray-100
                    flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('admin.telecallers.index') }}"
               class="px-6 py-3 text-center text-sm font-medium
                      text-gray-700 bg-white border border-gray-200
                      rounded-lg hover:bg-gray-100 transition">
                Cancel
            </a>

            <button type="submit"
                    class="px-6 py-3 text-sm font-semibold text-white
                           bg-[#24583B] rounded-lg hover:bg-[#173D2B]
                           transition shadow-sm">
                Create Telecaller
            </button>

        </div>

    </form>

</div>

@endsection
