@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">🛒 Keranjang Belanja</h2>
    
    @php
        $cart = session('cart', []);
        $total = 0;
    @endphp
    
    @if(empty($cart))
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <div class="text-6xl mb-4">🛒</div>
            <p class="text-gray-500 text-lg">Keranjang belanja Anda kosong</p>
            <a href="{{ route('products') }}" class="mt-6 inline-block bg-orange-600 text-white px-8 py-3 rounded-lg hover:bg-orange-700 transition">
                Mulai Belanja →
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="divide-y">
                @foreach($cart as $key => $item)
                    @php 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp
                    <div class="p-6 flex flex-col sm:flex-row gap-4">
                        <img src="{{ $item['image'] ?? 'https://via.placeholder.com/100' }}" alt="{{ $item['name'] }}" class="w-24 h-24 object-cover rounded-lg">
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $item['name'] }}</h3>
                            <div class="text-sm text-gray-500 mt-1 space-y-1">
                                <p>💾 Memori: {{ $item['memory'] ?? '-' }}</p>
                                <p>🎨 Warna: {{ $item['color_display'] ?? $item['color'] ?? '-' }}</p>
                            </div>
                            <p class="text-orange-600 font-bold mt-2">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <div class="flex items-center gap-2">
                                <form action="{{ route('cart.update', $key) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" 
                                           class="w-20 text-center border rounded-lg py-1"
                                           onchange="this.form.submit()">
                                </form>
                                <span class="font-semibold">= Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="bg-gray-50 p-6 border-t">
                <div class="flex justify-between items-center text-xl mb-4">
                    <span class="font-bold">Total Harga:</span>
                    <span class="text-orange-600 font-bold text-2xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="flex gap-3">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-2 border border-red-400 text-red-500 rounded-lg hover:bg-red-50 transition">
                            Kosongkan
                        </button>
                    </form>
                    <a href="{{ route('checkout') }}" class="flex-1 bg-orange-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-orange-700 transition">
                        Checkout →
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection