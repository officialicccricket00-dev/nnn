<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductDetailResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::active()
            ->with(['category','sizes'])
            ->filter($request->only(['category','gender','tag','min_price','max_price','search','sort']))
            ->paginate($request->integer('per_page', 12));

        return ProductResource::collection($products);
    }

    public function featured()
    {
        return ProductResource::collection(
            Product::active()->featured()->with(['category','sizes'])->limit(8)->get()
        );
    }

    public function onSale()
    {
        return ProductResource::collection(
            Product::active()->onSale()->with(['category','sizes'])->orderBy('created_at','desc')->paginate(12)
        );
    }

    public function show(string $slug)
    {
        $product = Product::active()
            ->with(['category','sizes','reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductDetailResource($product);
    }

    public function related(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $related = Product::active()
            ->with(['category','sizes'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)->get();

        return ProductResource::collection($related);
    }
}
