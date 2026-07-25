<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = Wishlist::with(['product.category','product.sizes'])
            ->where('user_id', $request->user()->id)
            ->get();
        return response()->json($items->pluck('product'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id'=>'required|exists:products,id']);
        Wishlist::firstOrCreate(['user_id'=>$request->user()->id,'product_id'=>$request->product_id]);
        return response()->json(['message'=>'Added to wishlist'], 201);
    }

    public function destroy(Request $request, int $id)
    {
        Wishlist::where('user_id',$request->user()->id)->where('product_id',$id)->delete();
        return response()->json(['message'=>'Removed from wishlist']);
    }
}
