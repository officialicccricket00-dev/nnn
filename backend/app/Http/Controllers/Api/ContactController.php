<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string','email'=>'required|email','message'=>'required|string']);
        ContactMessage::create($request->only('name','email','phone','subject','message'));
        return response()->json(['message'=>"Message received — we'll reply within 24 hours."]);
    }
}
