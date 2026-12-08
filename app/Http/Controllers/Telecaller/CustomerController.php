<?php
namespace App\Http\Controllers\Telecaller;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search        = trim($request->input('search', ''));
        $status        = $request->input('status', '');
        $orderActivity = $request->input('order_activity', '');

        // Customer statistics
        $totalCustomers = Customer::count();

        $activeCustomers = Customer::where('is_active', true)->count();

        $inactiveCustomers = Customer::where('is_active', false)->count();

        $newCustomers = Customer::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $customersWithOrders = Customer::has('orders')->count();

        // Customer listing
        $customers = Customer::query()
            ->withCount([
                'orders',
                'orders',
                'cartItems as cart_items_count',
                'wishlistItems as wishlist_items_count',

            ])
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

        return view('telecaller.customers.index', compact(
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
        // Customer order statistics
        $customer->loadCount('orders');

        $customer->loadSum([
            'orders as total_spent' => function ($query) {
                $query->where('payment_status', 'paid');
            },
        ], 'total_amount');

        // Customer addresses
        $addresses = $customer->addresses()
            ->latest('id')
            ->get();

        // Customer order history
        $orders = $customer->orders()
            ->with('items')
            ->latest('id')
            ->paginate(10, ['*'], 'orders_page');

        // Customer return history
        $returns = $customer->returns()
            ->latest('id')
            ->paginate(10, ['*'], 'returns_page');

        // Current cart with products, images and selected variants
        $cart = $customer->cart()
            ->with([
                'items.product.images',
                'items.variant',
            ])
            ->first();

        // Current cart subtotal
        $cartSubtotal = $cart
            ? $cart->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        })
            : 0;

        // Current wishlist with product images
        $wishlist = $customer->wishlist()
            ->with([
                'items.product.images',
            ])
            ->first();

        // Card counts
        $cartItemsCount = $customer->cartItems()->count();

        $wishlistItemsCount = $customer->wishlistItems()->count();

        $ordersCount = $customer->orders_count;

        $addressesCount = $addresses->count();

        return view('telecaller.customers.show', compact(
            'customer',
            'addresses',
            'orders',
            'returns',
            'cart',
            'cartSubtotal',
            'wishlist',
            'cartItemsCount',
            'wishlistItemsCount',
            'ordersCount',
            'addressesCount'
        ));
    }

}
