@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto text-center">
    <div class="bg-green-100 border border-green-400 rounded-xl p-8 mb-6">
        <div class="text-6xl mb-4">✅</div>
        <h2 class="text-2xl font-bold text-green-700">Pesanan Berhasil!</h2>
        <p class="text-gray-600 mt-2">Terima kasih telah berbelanja di humzz</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6 text-left">
        <h3 class="font-bold text-lg mb-4 border-b pb-2">Detail Pesanan</h3>
        <div class="space-y-2">
            <p><strong>Order ID:</strong> #{{ $order['id'] ?? 'ORD' . rand(1000, 9999) }}</p>
            <p><strong>Tanggal:</strong> {{ now()->format('d/m/Y H:i') }}</p>
            <p><strong>Status:</strong> <span class="text-green-600">Confirmed</span></p>
            <p class="text-lg font-bold pt-2"><strong>Total:</strong> <span class="text-orange-600">Rp {{ number_format($order['total'] ?? 0, 0, ',', '.') }}</span></p>
        </div>
    </div>
    
    <div class="mt-6 flex flex-col sm:flex-row gap-3">
        <a href="{{ route('home') }}" class="flex-1 bg-orange-600 text-white py-2 rounded-lg text-center hover:bg-orange-700 transition">
            Kembali ke Home
        </a>
        <a href="{{ route('products') }}" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg text-center hover:bg-gray-300 transition">
            Lihat Produk Lain
        </a>
    </div>
</div>
@endsection