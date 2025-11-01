<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

class CheckoutController extends Controller
{
    public function handleCheckout(Request $request){
        $paymentController = new PaymentController();
        $paymentResponse = $paymentController->process($request);

        if($paymentResponse instanceof \Illuminate\Http\JsonResponse){
            $paymentData = $paymentResponse->getData(true);
        } else {
            return $paymentResponse;

        }

        if(isset($paymentData['status']) && $paymentData['status'] === 'success'){
            $orderController = new OrderController();

           return $orderController->placeOrder($request);

           
        }

        return response()->json(['error' => $paymentData['message']?? 'payment failed',],400);

    }
}
