<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>humzz - Xiaomi Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .transition {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-orange-600">humzz</span>
                    <span class="ml-4 text-sm text-gray-500">Human x Car x Home</span>
                </div>
                
                <!-- Menu Navigasi -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-orange-600 transition">Home</a>
                    <a href="{{ route('products') }}" class="text-gray-700 hover:text-orange-600 transition">Products</a>
                    <a href="{{ route('cart') }}" class="text-gray-700 hover:text-orange-600 transition relative">
                        🛒 KERANGJANG
                        @php
                            $cartCount = session('cart', []);
                            $count = is_array($cartCount) ? array_sum(array_column($cartCount, 'quantity')) : 0;
                        @endphp
                        @if($count > 0)
                            <span class="absolute -top-2 -right-4 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ $count }}</span>
                        @endif
                    </a>
                    <a href="#" class="text-gray-700 hover:text-orange-600 transition">RIWAYAT</a>
                    <a href="#" class="text-gray-700 hover:text-orange-600 transition">KELEJAR</a>
                    
                    <!-- Tombol Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold transition">
                            LOGOUT
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} humzz - Human x Car x Home. All rights reserved.
        </div>
    </footer>
</body>
</html>