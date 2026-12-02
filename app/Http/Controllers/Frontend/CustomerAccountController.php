<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class CustomerAccountController extends Controller
{
    /**
     * Update customer name and profile picture.
     */
    public function updateProfile(Request $request, ImageService $imageService)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $customer = Auth::guard('customer')->user();

        $customer->name = $validated['name'];

        if ($request->hasFile('profile_image')) {

            // Delete previous profile image
            if ($customer->profile_image) {
                $imageService->delete($customer->profile_image);
            }

            // Save new profile image as WebP
            $customer->profile_image = $imageService->store(
                $request->file('profile_image'),
                'customers'
            );
        }

        $customer->save();

        return back()->with('success', 'Account details updated successfully.');
    }

    /**
     * Change customer password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:customer'],
            'password'         => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $customer = Auth::guard('customer')->user();

        $customer->password = $validated['password'];
        $customer->save();

        return back()->with('success', 'Password changed successfully.');
    }

    public function edit()
    {
        $customer = Auth::guard('customer')->user();

        return view('frontend.account.details', compact('customer'));
    }
}
