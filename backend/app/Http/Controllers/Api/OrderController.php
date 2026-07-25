<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem, Product, ProductSize, Coupon};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.size_id'          => 'nullable|exists:product_sizes,id',
            'items.*.quantity'         => 'required|integer|min:1',
            'shipping_full_name'       => 'required|string|max:150',
            'shipping_phone'           => 'required|string|max:20',
            'shipping_street'          => 'required|string|max:255',
            'shipping_city'            => 'required|string|max:100',
            'payment_method'           => 'required|in:cod,jazzcash,easypaisa,bank_transfer',
        ]);

        return DB::transaction(function () use ($request) {
            $subtotal = 0;
            $lineItems = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $size    = $item['size_id'] ? ProductSize::find($item['size_id']) : null;
                $price   = $size ? $size->effective_price : floatval($product->price);
                $qty     = $item['quantity'];

                $subtotal += $price * $qty;
                $lineItems[] = compact('product','size','price','qty');
            }

            $shippingFee  = $subtotal >= 4000 ? 0 : 200;
            $discountAmt  = 0;
            $coupon       = null;

            if ($request->coupon_code) {
                $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
                if ($coupon) {
                    [$ok, $msg] = $coupon->isValid($subtotal);
                    if ($ok) {
                        $discountAmt = $coupon->computeDiscount($subtotal);
                        $coupon->increment('usage_count');
                    }
                }
            }

            $total = $subtotal + $shippingFee - $discountAmt;

            $order = Order::create([
                'user_id'           => $request->user()?->id,
                'payment_method'    => $request->payment_method,
                'subtotal'          => $subtotal,
                'shipping_fee'      => $shippingFee,
                'discount_amount'   => $discountAmt,
                'total'             => $total,
                'coupon_id'         => $coupon?->id,
                'guest_name'        => $request->shipping_full_name,
                'guest_phone'       => $request->shipping_phone,
                'guest_email'       => $request->email ?? '',
                'shipping_full_name'=> $request->shipping_full_name,
                'shipping_phone'    => $request->shipping_phone,
                'shipping_street'   => $request->shipping_street,
                'shipping_city'     => $request->shipping_city,
                'shipping_province' => $request->shipping_province ?? '',
                'shipping_postal_code'=> $request->shipping_postal_code ?? '',
                'notes'             => $request->notes ?? '',
            ]);

            foreach ($lineItems as $li) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'product_id'=> $li['product']->id,
                    'size_id'   => $li['size']?->id,
                    'size_label'=> $li['size']?->size_label ?? 'Standard',
                    'quantity'  => $li['qty'],
                    'unit_price'=> $li['price'],
                ]);
            }

            $order->load('items.product','items.size','coupon');

            return response()->json([
                'order_number' => $order->order_number,
                'total'        => $order->total,
                'status'       => $order->status,
                'whatsapp_url' => $order->whatsapp_url,
            ], 201);
        });
    }

    public function myOrders(Request $request)
    {
        $orders = Order::with(['items.product'])
            ->where('user_id', $request->user()->id)
            ->latest()->paginate(10);
        return response()->json($orders);
    }

    public function show(Request $request, int $id)
    {
        $order = Order::with(['items.product','items.size','coupon'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);
        return response()->json($order);
    }
}
