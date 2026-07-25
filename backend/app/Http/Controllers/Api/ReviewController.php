<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Product, Review};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'required|string|max:1000']);
        $product = Product::where('slug',$slug)->firstOrFail();

        $existing = Review::where('product_id',$product->id)->where('user_id',$request->user()->id)->exists();
        if ($existing) return response()->json(['message'=>'Already reviewed'], 409);

        Review::create(['product_id'=>$product->id,'user_id'=>$request->user()->id,'rating'=>$request->rating,'comment'=>$request->comment,'is_approved'=>true]);

        $stats = Review::where('product_id',$product->id)->where('is_approved',true)->selectRaw('AVG(rating) as avg, COUNT(*) as cnt')->first();
        $product->update(['rating_avg'=>round($stats->avg,2),'rating_count'=>$stats->cnt]);

        return response()->json(['message'=>'Review submitted'], 201);
    }
}
