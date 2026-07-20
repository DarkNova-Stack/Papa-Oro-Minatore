<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Checkout;
use App\Models\CheckoutItem;
use App\Models\DigitalProduct;
class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Checkout::with(['items.digitalProduct'])
            ->orderBy('created_at', 'desc');

        // Search by order #, name, or email
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        // Product filter
        if ($request->filled('product') && $request->get('product') !== 'all') {
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('digital_product_id', $request->get('product'));
            });
        }

        $orders = $query->get();

        // Stats
        $totalOrders = Checkout::count();
        $totalRevenue = Checkout::where('status', 'paid')->sum('total');
        $downloads = CheckoutItem::sum('quantity');
        $pending = Checkout::where('status', 'pending')->count();

        // Weekly stats
        $weekStart = now()->startOfWeek();
        $weekOrders = Checkout::where('created_at', '>=', $weekStart)->count();
        $weekRevenue = Checkout::where('status', 'paid')->where('created_at', '>=', $weekStart)->sum('total');
        $weekDownloads = CheckoutItem::where('created_at', '>=', $weekStart)->sum('quantity');

        // Product filter dropdown
        $productList = DigitalProduct::orderBy('title')->get(['id', 'title']);

        return view('dashboard.dashboard-orders', compact(
            'orders', 'totalOrders', 'totalRevenue', 'downloads', 'pending',
            'weekOrders', 'weekRevenue', 'weekDownloads', 'productList'
        ));
    }
}
