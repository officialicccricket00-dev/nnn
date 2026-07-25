<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $users = User::role('customer')
            ->when($request->search, fn($q,$s)=>$q->where('full_name','like',"%{$s}%")->orWhere('email','like',"%{$s}%")->orWhere('phone','like',"%{$s}%"))
            ->withCount('orders')->latest()->paginate(20);
        return response()->json($users);
    }

    public function show(int $id)
    {
        $user = User::with(['orders'=>fn($q)=>$q->latest()->limit(10)])->findOrFail($id);
        return response()->json($user);
    }
}
