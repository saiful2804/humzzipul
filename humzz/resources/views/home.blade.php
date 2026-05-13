@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl p-12 text-white text-center">
    <h1 class="text-5xl font-bold mb-4">Dapatkan Harga Terbaik</h1>
    <p class="text-xl mb-8">Xiaomi 17 Series - Inovasi Tanpa Batas</p>
    <a href="{{ route('products') }}" class="inline-block bg-white text-orange-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
        GET STARTED →
    </a>
</div>

<div class="mt-12">
    <h2 class="text-2xl font-bold mb-6">Produk Unggulan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
            <img src="https://via.placeholder.com/600x400?text=Xiaomi+17+Ultra" alt="Xiaomi 17 Ultra" class="w-full h-64 object-cover">
            <div class="p-4">
                <h3 class="text-xl font-bold">Xiaomi 17 Ultra</h3>
                <p class="text-gray-600">16/512GB - Leica Camera</p>
                <p class="text-orange-600 font-bold mt-2">Rp 15.999.000</p>
                <a href="{{ route('products') }}" class="mt-3 inline-block w-full text-center bg-orange-600 text-white py-2 rounded-lg">Lihat Detail</a>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
            <img src="https://via.placeholder.com/600x400?text=Xiaomi+17" alt="Xiaomi 17" class="w-full h-64 object-cover">
            <div class="p-4">
                <h3 class="text-xl font-bold">Xiaomi 17</h3>
                <p class="text-gray-600">12/256GB - Flagship Performance</p>
                <p class="text-orange-600 font-bold mt-2">Rp 12.999.000</p>
                <a href="{{ route('products') }}" class="mt-3 inline-block w-full text-center bg-orange-600 text-white py-2 rounded-lg">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>
@endsection