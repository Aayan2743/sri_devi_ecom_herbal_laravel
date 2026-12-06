<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search        = trim($request->input('search', ''));
        $status        = $request->input('status', '');
        $orderActivity = $request->input('order_activity', '');

        // Statistics
        $totalCustomers = Customer::count();

        $activeCustomers = Customer::where('is_active', true)->count();

        $inactiveCustomers = Customer::where('is_active', false)->count();

        $newCustomers = Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $customersWithOrders = Customer::has('orders')->count();

        // Customer listing
        $customers = Customer::query()
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => function ($query) {
                    $query->where('payment_status', 'paid');
                },
            ], 'total_amount')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->when($orderActivity === 'with_orders', function ($query) {
                $query->has('orders');
            })
            ->when($orderActivity === 'without_orders', function ($query) {
                $query->doesntHave('orders');
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers',
            'newCustomers',
            'customersWithOrders',
            'search',
            'status',
            'orderActivity'
        ));
    }

    public function show(Customer $customer)
    {
        // Customer statistics
        $customer->loadCount('orders');

        $customer->loadSum([
            'orders as total_spent' => function ($query) {
                $query->where('payment_status', 'paid');
            },
        ], 'total_amount');

        // Delivery addresses
        $addresses = $customer->addresses()
            ->latest('id')
            ->get();

        // Order history with purchased products
        $orders = $customer->orders()
            ->with('items')
            ->latest('id')
            ->paginate(10, ['*'], 'orders_page');

        // Return history
        $returns = $customer->returns()
            ->latest('id')
            ->paginate(10, ['*'], 'returns_page');

        return view('admin.customers.show', compact(
            'customer',
            'addresses',
            'orders',
            'returns'
        ));
    }
}
