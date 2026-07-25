<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['items.product','user'])
            ->when($request->status, fn($q,$s)=>$q->where('status',$s))
            ->when($request->payment_status, fn($q,$s)=>$q->where('payment_status',$s))
            ->when($request->search, fn($q,$s)=>$q->where('order_number','like',"%{$s}%")->orWhere('guest_name','like',"%{$s}%"))
            ->latest()->paginate(20);
        return response()->json($orders);
    }

    public function show(int $id)
    {
        return response()->json(Order::with(['items.product','items.size','user','coupon'])->findOrFail($id));
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['status'=>'nullable|in:pending,confirmed,packed,shipped,delivered,cancelled,returned','payment_status'=>'nullable|in:unpaid,pending_review,paid,refunded,failed']);
        $order = Order::findOrFail($id);
        $order->update(array_filter($request->only('status','payment_status','notes')));
        return response()->json(['message'=>'Order updated','order'=>$order]);
    }
}
