<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CouponUsage;
use Illuminate\Http\Request;

class CouponUsageController extends Controller
{
    public function index(Request $request)
    {
        $query = CouponUsage::with([
            'coupon:id,name,code,discount_type',
            'customer:id,name,email,mobile',
            'order:id,order_number',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('coupon', function ($couponQuery) use ($search) {
                    $couponQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    })
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('coupon_id')) {
            $query->where('coupon_id', $request->coupon_id);
        }

        $usages = $query->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.coupon-usages.index', compact('usages'));
    }
}
