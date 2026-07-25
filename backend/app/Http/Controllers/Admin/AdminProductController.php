<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, ProductSize};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::with(['category','sizes'])
            ->when($request->search, fn($q,$s)=>$q->where('name','like',"%{$s}%"))
            ->when($request->category_id, fn($q,$c)=>$q->where('category_id',$c))
            ->latest()->paginate(20);
        return response()->json($q);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       =>'required|string|max:200',
            'price'      =>'required|numeric|min:0',
            'category_id'=>'required|exists:categories,id',
            'gender'     =>'required|in:girls,boys,unisex',
        ]);
        $product = Product::create($request->except(['sizes','images']));
        if ($request->sizes) {
            foreach ($request->sizes as $i=>$size) {
                ProductSize::create(['product_id'=>$product->id,'size_label'=>$size['label'],'price_adjustment'=>$size['price_adjustment']??0,'stock_quantity'=>$size['stock']??10,'sort_order'=>$i]);
            }
        }
        return response()->json($product->load('sizes','category'), 201);
    }

    public function show(int $id) { return response()->json(Product::with(['category','sizes','reviews.user'])->findOrFail($id)); }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->except(['sizes','images']));
        if ($request->sizes) {
            $product->sizes()->delete();
            foreach ($request->sizes as $i=>$size) {
                ProductSize::create(['product_id'=>$product->id,'size_label'=>$size['label'],'price_adjustment'=>$size['price_adjustment']??0,'stock_quantity'=>$size['stock']??10,'sort_order'=>$i]);
            }
        }
        return response()->json($product->load('sizes','category'));
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active'=>false]);
        return response()->json(['message'=>'Product hidden']);
    }

    public function uploadImages(Request $request, int $id)
    {
        $request->validate(['primary'=>'nullable|image|max:5120','secondary'=>'nullable|image|max:5120']);
        $product = Product::findOrFail($id);
        if ($request->hasFile('primary')) {
            $path = $request->file('primary')->store('products','public');
            $product->update(['primary_image'=>$path]);
        }
        if ($request->hasFile('secondary')) {
            $path = $request->file('secondary')->store('products','public');
            $product->update(['secondary_image'=>$path]);
        }
        return response()->json(['message'=>'Images uploaded','product'=>$product]);
    }
}
