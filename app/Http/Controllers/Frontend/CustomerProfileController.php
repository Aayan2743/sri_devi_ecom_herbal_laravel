<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CustomerProfileController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        return view('frontend.account.profile', compact('customer'));
    }
}
