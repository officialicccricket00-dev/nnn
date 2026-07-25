<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, User, OrderItem};
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('payment_status','paid')->sum('total');
        $totalOrders  = Order::count();
        $pendingOrders= Order::where('status','pending')->count();
        $totalProducts= Product::where('is_active',true)->count();
        $totalCustomers=User::role('customer')->count();

        $recentOrders = Order::with(['items.product','user'])
            ->latest()->limit(10)->get()
            ->map(fn($o)=>[
                'id'=>$o->id,'order_number'=>$o->order_number,'total'=>$o->total,
                'status'=>$o->status,'payment_status'=>$o->payment_status,
                'customer_name'=>$o->user?->full_name ?? $o->guest_name,
                'created_at'=>$o->created_at,
            ]);

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as units_sold'), DB::raw('SUM(unit_price*quantity) as revenue'))
            ->with('product:id,name,price,primary_image')
            ->groupBy('product_id')->orderByDesc('units_sold')->limit(5)->get();

        $monthlyRevenue = Order::where('payment_status','paid')
            ->selectRaw('DATE_FORMAT(created_at,"%Y-%m") as month, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('month')->orderBy('month','desc')->limit(6)->get();

        return response()->json(compact('totalRevenue','totalOrders','pendingOrders','totalProducts','totalCustomers','recentOrders','topProducts','monthlyRevenue'));
    }

    public function analytics()
    {
        $salesByCategory = OrderItem::join('products','products.id','=','order_items.product_id')
            ->join('categories','categories.id','=','products.category_id')
            ->selectRaw('categories.name as category, SUM(order_items.quantity) as units')
            ->groupBy('categories.name')->get();

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')->groupBy('status')->get();
        $ordersByPayment= Order::selectRaw('payment_method, COUNT(*) as count')->groupBy('payment_method')->get();

        return response()->json(compact('salesByCategory','ordersByStatus','ordersByPayment'));
    }
}
