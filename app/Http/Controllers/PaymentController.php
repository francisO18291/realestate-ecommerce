<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\MpesaService;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
     public function process(Request $request)
    {
        $method = $request->payment_method;
        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->latest()->first();

        if (!$order) {
            return redirect()->back()->with('error', 'No order found.');
        }

        switch ($method) {
            case 'COD':
                return $this->handleCOD($order);
            case 'PayPal':
                return $this->handlePayPal($order);
            case 'MPESA':
                return $this->handleMPESA($order);
            default:
                return redirect()->back()->with('error', 'Invalid payment method.');
        }
    }

    protected function handleCOD($order)
    {
        Payment::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'amount' => $order->total,
        ]);
        
        return redirect()->route('payment.success')->with('message', 'Order placed. Pay on delivery.');
    }

    protected function handlePayPal($order)
    {
        // We'll integrate real PayPal API here later
        return redirect()->route('payment.success')->with('message', 'Redirecting to PayPal...');
    }

    protected function handleMPESA($order)
    {
        $mpesa = new MpesaService();
    $phone = request('phone'); 

    $response = $mpesa->stkPush($order->total_amount, $phone, $order->id);

    if (isset($response['ResponseCode']) && $response['ResponseCode'] == '0') {
        return redirect()->route('payment.success')->with('message', 'M-PESA STK push sent to your phone. Please confirm payment.');
    } else {
        return redirect()->route('payment.failure')->with('error', 'Failed to initiate M-PESA payment.');
    }
        
    }

    public function success()
    {
        return view('payment.success');
    }

    public function failure()
    {
        return view('payment.failure');
    }
}
