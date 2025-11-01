<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\MpesaController;

class MpesaController extends Controller
{
    public function callback(Request $request)
    {
        $data = $request->all();

        if (isset($data['Body']['stkCallback']['ResultCode']) && $data['Body']['stkCallback']['ResultCode'] == 0) {
            $info = $data['Body']['stkCallback']['CallbackMetadata']['Item'];
            $amount = $info[0]['Value'];
            $mpesaCode = $info[1]['Value'];
            $phone = $info[4]['Value'];

           
            $orderId = explode('-', $data['Body']['stkCallback']['MerchantRequestID'])[1] ?? null;
            $order = Order::find($orderId);

            if ($order) {
                Payment::create([
                    'user_id' => $order->user_id,
                    'order_id' => $order->id,
                    'payment_method' => 'MPESA',
                    'payment_status' => 'completed',
                    'transaction_id' => $mpesaCode,
                    'amount' => $amount,
                ]);

                $order->update(['status' => 'paid']);
            }
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    }
}
