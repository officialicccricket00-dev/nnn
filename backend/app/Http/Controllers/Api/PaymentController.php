<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Http, Log};

class PaymentController extends Controller
{
    private function jcHash(array $params, string $salt): string
    {
        $sorted = collect($params)->filter()->sortKeys()->values()->join('&');
        return strtoupper(hash_hmac('sha256', $salt.'&'.$sorted, $salt));
    }

    private function epHash(array $params, string $key): string
    {
        $val = collect($params)->sortKeys()->values()->join('');
        return hash('sha256', $val.$key);
    }

    public function jazzCashInitiate(Request $request)
    {
        $request->validate(['order_number'=>'required','mobile_number'=>'required']);
        $order = Order::where('order_number',$request->order_number)->firstOrFail();
        if ($order->payment_status === 'paid') return response()->json(['error'=>'Already paid'],409);

        $cfg      = config('payment.jazzcash');
        $txnRef   = 'T'.now()->format('YmdHis').rand(1000,9999);
        $amount   = (int)($order->total * 100);
        $expiry   = now()->addHour()->format('YmdHis');

        $params = [
            'pp_Version'           =>'2.0','pp_TxnType'=>'MWALLET','pp_Language'=>'EN',
            'pp_MerchantID'        =>$cfg['merchant_id'],'pp_Password'=>$cfg['password'],
            'pp_TxnRefNo'         =>$txnRef,'pp_Amount'=>(string)$amount,
            'pp_TxnCurrency'      =>'PKR','pp_TxnDateTime'=>now()->format('YmdHis'),
            'pp_BillReference'    =>$order->order_number,'pp_Description'=>"Lamlibaas Order {$order->order_number}",
            'pp_TxnExpiryDateTime'=>$expiry,'pp_ReturnURL'=>$cfg['return_url'],
            'pp_MobileNumber'     =>$request->mobile_number,'pp_CNIC'=>'',
        ];
        $params['pp_SecureHash'] = $this->jcHash($params, $cfg['integrity_salt']);

        if ($cfg['mode'] === 'sandbox') {
            $order->update(['gateway_txn_ref'=>$txnRef,'payment_status'=>'paid','status'=>'confirmed']);
            return response()->json(['gateway'=>'jazzcash','mode'=>'sandbox','status'=>'paid','txn_ref'=>$txnRef,'_note'=>'Sandbox auto-approved']);
        }

        $res = Http::post($cfg['endpoint_mwallet'], $params)->json();
        if (($res['pp_ResponseCode']??'') === '000') {
            $order->update(['gateway_txn_ref'=>$txnRef,'payment_status'=>'paid','status'=>'confirmed']);
        }
        return response()->json(['gateway'=>'jazzcash','status'=>($res['pp_ResponseCode']??'')===  '000'?'paid':'failed','response'=>$res]);
    }

    public function jazzCashWeb(Request $request)
    {
        $request->validate(['order_number'=>'required']);
        $order  = Order::where('order_number',$request->order_number)->firstOrFail();
        $cfg    = config('payment.jazzcash');
        $txnRef = 'T'.now()->format('YmdHis').rand(1000,9999);

        $params = [
            'pp_Version'=>'1.1','pp_TxnType'=>'','pp_Language'=>'EN',
            'pp_MerchantID'=>$cfg['merchant_id'],'pp_Password'=>$cfg['password'],
            'pp_TxnRefNo'=>$txnRef,'pp_Amount'=>(string)((int)($order->total*100)),
            'pp_TxnCurrency'=>'PKR','pp_TxnDateTime'=>now()->format('YmdHis'),
            'pp_BillReference'=>$order->order_number,'pp_Description'=>"Lamlibaas {$order->order_number}",
            'pp_TxnExpiryDateTime'=>now()->addHour()->format('YmdHis'),
            'pp_ReturnURL'=>$cfg['return_url'],
            'ppmpf_1'=>'','ppmpf_2'=>'','ppmpf_3'=>'','ppmpf_4'=>'','ppmpf_5'=>'',
        ];
        $params['pp_SecureHash'] = $this->jcHash($params, $cfg['integrity_salt']);
        $action = $cfg['mode']==='sandbox'
            ? 'https://sandbox.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/'
            : 'https://payments.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/';

        return response()->json(['form_action'=>$action,'form_fields'=>$params,'txn_ref'=>$txnRef]);
    }

    public function jazzCashCallback(Request $request)
    {
        $data  = $request->all();
        $order = Order::where('order_number',$data['pp_BillReference']??'')->first();
        if ($order && ($data['pp_ResponseCode']??'')  === '000') {
            $order->update(['payment_status'=>'paid','status'=>'confirmed','gateway_txn_ref'=>$data['pp_TxnRefNo']??'']);
        }
        return redirect(config('app.frontend_url').'/checkout/payment-callback?order='.$order?->order_number.'&status='.((($data['pp_ResponseCode']??'')  === '000')?'success':'failed'));
    }

    public function easypaisaInitiate(Request $request)
    {
        $request->validate(['order_number'=>'required','mobile_number'=>'required']);
        $order  = Order::where('order_number',$request->order_number)->firstOrFail();
        $cfg    = config('payment.easypaisa');
        $txnRef = strtoupper(str_replace('-','',\Illuminate\Support\Str::uuid()->toString())  );

        $params = ['orderId'=>$order->order_number,'storeId'=>$cfg['store_id'],'transactionAmount'=>number_format($order->total,2,'.',''),'mobileAccountNo'=>$request->mobile_number,'transactionType'=>$request->account_type??'MA'];
        $params['encryptedHashRequest'] = $this->epHash($params, $cfg['hash_key']);

        if ($cfg['mode'] === 'sandbox') {
            $order->update(['gateway_txn_ref'=>$txnRef,'payment_status'=>'paid','status'=>'confirmed']);
            return response()->json(['gateway'=>'easypaisa','mode'=>'sandbox','status'=>'paid','txn_ref'=>$txnRef]);
        }

        $res = Http::withHeaders(['storeId'=>$cfg['store_id'],'Hash'=>$params['encryptedHashRequest']])->post($cfg['endpoint_api'],$params)->json();
        if (($res['responseCode']??'') === '0000') $order->update(['gateway_txn_ref'=>$txnRef,'payment_status'=>'paid','status'=>'confirmed']);
        return response()->json(['gateway'=>'easypaisa','status'=>($res['responseCode']??'')==='0000'?'paid':'failed','response'=>$res]);
    }

    public function easypaisaWeb(Request $request)
    {
        $request->validate(['order_number'=>'required']);
        $order  = Order::where('order_number',$request->order_number)->firstOrFail();
        $cfg    = config('payment.easypaisa');
        $params = ['storeId'=>$cfg['store_id'],'amount'=>(string)$order->total,'postBackURL'=>$cfg['return_url'],'orderRefNum'=>$order->order_number,'expiryDate'=>now()->addHour()->format('Ymd His'),'autoRedirect'=>'1','merchantHashedReq'=>''];
        $params['merchantHashedReq'] = $this->epHash(array_filter($params,fn($k)=>$k!=='merchantHashedReq','ARRAY_FILTER_USE_KEY'), $cfg['hash_key']);
        return response()->json(['form_action'=>$cfg['endpoint'],'form_fields'=>$params]);
    }

    public function easypaisaCallback(Request $request)
    {
        $order = Order::where('order_number',$request->orderRefNum??'')->first();
        if ($order && in_array($request->responseCode??'',['0000','00','SUCCESS'])) $order->update(['payment_status'=>'paid','status'=>'confirmed','gateway_txn_ref'=>$request->transactionId??'']);
        return redirect(config('app.frontend_url').'/checkout/payment-callback?order='.$order?->order_number);
    }

    public function uploadProof(Request $request)
    {
        $request->validate(['order_number'=>'required','proof'=>'required|image|max:5120']);
        $order = Order::where('order_number',$request->order_number)->firstOrFail();
        $path  = $request->file('proof')->store('payment_proofs','public');
        $order->update(['payment_proof'=>$path,'payment_status'=>'pending_review']);
        return response()->json(['message'=>'Proof uploaded successfully']);
    }

    public function status(Request $request, string $number)
    {
        $order = Order::where('order_number',$number)->firstOrFail();
        return response()->json(['order_number'=>$order->order_number,'payment_status'=>$order->payment_status,'payment_method'=>$order->payment_method,'total'=>$order->total]);
    }
}
