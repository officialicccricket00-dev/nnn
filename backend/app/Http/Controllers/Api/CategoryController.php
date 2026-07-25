<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $cats = Category::with('children')->whereNull('parent_id')->where('is_active',true)->orderBy('sort_order')->get();
        return response()->json($cats);
    }
}
