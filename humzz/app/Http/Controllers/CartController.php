<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Get selected options from request
        $selectedMemory = $request->input('memory', '');
        $selectedColor = $request->input('color', '');
        $quantity = $request->input('quantity', 1);
        
        // Parse memory options to find price
        $memoryOptions = json_decode($product->memory_options, true);
        $selectedMemoryData = null;
        $finalPrice = $product->price;
        
        foreach($memoryOptions as $option) {
            if($option['id'] == $selectedMemory) {
                $selectedMemoryData = $option;
                $finalPrice = $option['price'];
                break;
            }
        }
        
        // Parse color options
        $colorOptions = json_decode($product->color_options, true);
        $selectedColorData = null;
        foreach($colorOptions as $color) {
            if($color['name'] == $selectedColor || $color['code'] == $selectedColor) {
                $selectedColorData = $color;
                break;
            }
        }
        
        // Create cart item key (unique per product + variant + color)
        $cartKey = $id . '_' . $selectedMemory . '_' . $selectedColor;
        
        $cart = session()->get('cart', []);
        
        if(isset($cart[$cartKey])) {
            // Item already in cart, update quantity
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            // Add new item to cart
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'memory' => $selectedMemory,
                'color' => $selectedColor,
                'color_display' => $selectedColorData ? $selectedColorData['name'] : $selectedColor,
                'quantity' => $quantity,
                'price' => $finalPrice,
                'image' => $product->image_url
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', $product->name . ' (' . $selectedMemory . ', ' . ($selectedColorData['name'] ?? $selectedColor) . ') ditambahkan ke keranjang');
    }
    
    public function update(Request $request, $key)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->input('quantity', 1);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart')->with('success', 'Keranjang berhasil diupdate');
    }
    
    public function remove($key)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart')->with('success', 'Item berhasil dihapus');
    }
    
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart')->with('success', 'Keranjang dikosongkan');
    }
}