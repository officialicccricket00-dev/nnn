<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function track(Request $request, string $number)
    {
        $order = Order::with(['items.product','items.size'])
            ->where('order_number', $number)
            ->firstOrFail();
        if ($request->phone && !str_ends_with($order->shipping_phone, substr($request->phone,-4))) {
            return response()->json(['message'=>'Phone does not match'], 403);
        }
        return response()->json([
            'order_number'   => $order->order_number,
            'status'         => $order->status,
            'status_step'    => $order->status_step,
            'payment_status' => $order->payment_status,
            'total'          => $order->total,
            'items'          => $order->items,
            'shipping_city'  => $order->shipping_city,
            'created_at'     => $order->created_at,
        ]);
    }
}
