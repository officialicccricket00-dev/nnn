<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function validate(Request $request)
    {
        $request->validate(['code'=>'required','order_subtotal'=>'required|numeric']);
        $coupon = Coupon::where('code', strtoupper($request->code))->first();
        if (!$coupon) return response()->json(['message'=>'Invalid coupon code'], 400);

        [$ok,$msg] = $coupon->isValid(floatval($request->order_subtotal));
        if (!$ok) return response()->json(['message'=>$msg], 400);

        $discount = $coupon->computeDiscount(floatval($request->order_subtotal));
        return response()->json(['code'=>$coupon->code,'discount'=>$discount,'type'=>$coupon->discount_type,'value'=>$coupon->discount_value]);
    }
}
