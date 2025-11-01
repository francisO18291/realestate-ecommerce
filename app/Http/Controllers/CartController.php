<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index(){
        $cart = session()->get('cart',[]);
        $total = array_sum(array_map(fn($item)=> $item['price']*$item['quantity'],$cart));

        return view('cart',compact('cart','total'));
    }

    public function add(Request $request,$id){
        $product = Product::findOrFail($id);
        $cart = session()->get('cart',[]);

        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
        }else{
            $cart[$id]=[
                'name'=>$product->name,
                'price'=>$product->price,
                'quantity'=>1,
                'image'=>$product->image
            ];
        }
        session()->put('cart',$cart);
        return redirect()->back()->with('success','product added to cart');
    }

    public function update(Request $request,$id){
        $cart = session()->get('cart',[]);

        if(isset($cart[$id])){
            $cart[$id]['quantity']=$request->quantity;
            session()->put('cart',$cart);
        }
        return redirect()->back()->with('success','Cart updated');

    }

    public function remove($id){
        $cart = session()->get('cart',[]);

        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart',$cart);
        }
         return redirect()->back()->with('success','Product removed from cart');

    }

    public function clear(){
        session()->forget('cart');
        return redirect()->back()->with('success','Cart is cleared');
    }
}
