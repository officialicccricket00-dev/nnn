<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Validator};

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $v = Validator::make($request->all(), [
            'full_name' => 'required|string|max:150',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
            'phone'     => 'nullable|unique:users',
        ]);
        if ($v->fails()) return response()->json(['errors'=>$v->errors()], 422);

        $user = User::create([
            'full_name'   => $request->full_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'password'    => Hash::make($request->password),
            'is_verified' => true,
        ]);
        $user->assignRole('customer');
        $token = $user->createToken('auth')->plainTextToken;

        return response()->json(['token'=>$token,'user'=>$this->userPayload($user)], 201);
    }

    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($request->only('email','password'))) {
            return response()->json(['message'=>'Invalid credentials'], 401);
        }
        $user  = Auth::user();
        $token = $user->createToken('auth')->plainTextToken;
        return response()->json(['token'=>$token,'user'=>$this->userPayload($user)]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Logged out']);
    }

    public function me(Request $request)
    {
        return response()->json($this->userPayload($request->user()));
    }

    public function updateProfile(Request $request)
    {
        $request->validate(['full_name'=>'required|string|max:150','phone'=>'nullable']);
        $request->user()->update($request->only('full_name','phone'));
        return response()->json(['message'=>'Profile updated','user'=>$this->userPayload($request->user()->fresh())]);
    }

    public function changePassword(Request $request)
    {
        $request->validate(['old_password'=>'required','new_password'=>'required|min:6']);
        if (!Hash::check($request->old_password, $request->user()->password)) {
            return response()->json(['message'=>'Current password incorrect'], 400);
        }
        $request->user()->update(['password'=>Hash::make($request->new_password)]);
        return response()->json(['message'=>'Password changed']);
    }

    public function otpRequest(Request $request)
    {
        $request->validate(['phone'=>'required']);
        $code = rand(1000, 9999);
        // Store OTP (in production: send via SMS gateway)
        cache()->put('otp_'.$request->phone, $code, now()->addMinutes(5));
        return response()->json(['message'=>'OTP sent','_dev_code'=>$code]);
    }

    public function otpVerify(Request $request)
    {
        $request->validate(['phone'=>'required','code'=>'required']);
        $stored = cache()->get('otp_'.$request->phone);
        if (!$stored || $stored != $request->code) {
            return response()->json(['message'=>'Invalid or expired OTP'], 400);
        }
        cache()->forget('otp_'.$request->phone);
        $user = User::firstOrCreate(
            ['phone'=>$request->phone],
            ['full_name'=>'Customer','email'=>$request->phone.'@otp.lamlibaas.com','password'=>Hash::make(str()->random(16)),'is_verified'=>true]
        );
        if (!$user->hasAnyRole(['admin','staff','customer'])) $user->assignRole('customer');
        $token = $user->createToken('auth')->plainTextToken;
        return response()->json(['token'=>$token,'user'=>$this->userPayload($user)]);
    }

    private function userPayload(User $u): array
    {
        return ['id'=>$u->id,'name'=>$u->full_name,'email'=>$u->email,'phone'=>$u->phone,'role'=>$u->getRoleNames()->first(),'avatar_url'=>$u->avatar_url,'is_verified'=>$u->is_verified];
    }
}
