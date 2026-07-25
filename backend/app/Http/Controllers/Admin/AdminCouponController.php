<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class AdminCouponController extends Controller
{
    public function index()    { return response()->json(Coupon::latest()->get()); }

    public function store(Request $request)
    {
        $request->validate(['code'=>'required|unique:coupons','discount_type'=>'required|in:percent,fixed','discount_value'=>'required|numeric|min:0']);
        return response()->json(Coupon::create($request->all()), 201);
    }

    public function update(Request $request, int $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update($request->all());
        return response()->json($coupon);
    }

    public function destroy(int $id) { Coupon::findOrFail($id)->delete(); return response()->json(['message'=>'Deleted']); }
}
