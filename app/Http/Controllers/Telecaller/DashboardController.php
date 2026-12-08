<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\TelecallerCall;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index11()
    {
        return view('telecaller.dashboard');
    }

    public function index()
    {
        $telecallerId = Auth::guard('telecaller')->id();

        $totalCustomers = Customer::count();

        $callsCompleted = TelecallerCall::where(
            'telecaller_id',
            $telecallerId
        )
            ->where('call_status', 'completed')
            ->count();

        $followUpsPending = TelecallerCall::where(
            'telecaller_id',
            $telecallerId
        )
            ->whereNotNull('follow_up_at')
            ->count();

        $ordersCreated = Order::where(
            'created_by_telecaller_id',
            $telecallerId
        )->count();

        return view('telecaller.dashboard', compact(
            'totalCustomers',
            'callsCompleted',
            'followUpsPending',
            'ordersCreated'
        ));
    }
}
