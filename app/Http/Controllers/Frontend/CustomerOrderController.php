<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $orders = $customer->orders()
            ->with(['items', 'payments'])
            ->where('payment_status', 'paid')
            ->latest()
            ->paginate(10);

        // dd($orders);

        return view('frontend.account.orders.index', compact('orders'));
    }
}
