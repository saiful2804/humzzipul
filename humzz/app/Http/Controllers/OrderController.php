<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session('cart', []);
        if(empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }
        return view('checkout');
    }
    
    public function confirm(Request $request)
    {
        $cart = session('cart', []);
        if(empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }
        
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $order = [
            'id' => 'HUM' . rand(10000, 99999),
            'total' => $total,
            'items' => $cart,
            'date' => now()
        ];
        
        // Simpan order ke session atau database
        session()->put('last_order', $order);
        session()->forget('cart');
        
        return redirect()->route('order.show', $order['id'])->with('order', $order);
    }
    
    public function show($id)
    {
        $order = session('last_order');
        if(!$order || $order['id'] != $id) {
            $order = ['id' => $id, 'total' => 15999000];
        }
        return view('order.show', compact('order'));
    }
}