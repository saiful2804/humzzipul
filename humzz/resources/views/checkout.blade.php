@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Confirm order</h2>
    
    @php
        $cart = session('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    @endphp
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="space-y-3">
            @foreach($cart as $item)
                <div class="flex justify-between py-2">
                    <span>{{ $item['name'] }} <span class="text-gray-400">x{{ $item['quantity'] }}</span></span>
                    <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                </div>
            @endforeach
            
            <div class="border-t mt-4 pt-4">
                <div class="flex justify-between font-bold text-lg">
                    <span>Total harga</span>
                    <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <form action="{{ route('order.confirm') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                Konfirmasi Pesanan →
            </button>
        </form>
        
        <a href="{{ route('cart') }}" class="block mt-3 text-center text-gray-500 hover:text-gray-700">
            ← Kembali ke Keranjang
        </a>
    </div>
</div>
@endsection