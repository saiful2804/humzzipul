@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold">Products</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    @foreach($products as $product)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-72 object-cover">
        <div class="p-6">
            <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
            
            @if($product->old_price)
                <p class="text-sm text-gray-400 line-through">Rp {{ number_format($product->old_price, 0, ',', '.') }}</p>
            @endif
            
            <!-- Pilihan Memori (RAM/Storage) -->
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700 block mb-2">Pilih Memori:</label>
                <div class="flex flex-wrap gap-2" id="memory-options-{{ $product->id }}">
                    @php
                        $memoryOptions = json_decode($product->memory_options, true);
                        $selectedMemory = $memoryOptions[0]['id'] ?? '';
                    @endphp
                    @foreach($memoryOptions as $index => $memory)
                        <button type="button" 
                                class="memory-btn px-4 py-2 border rounded-lg text-sm transition {{ $index === 0 ? 'bg-orange-600 text-white border-orange-600' : 'bg-gray-100 text-gray-700 hover:border-orange-400' }}"
                                data-product="{{ $product->id }}"
                                data-memory="{{ $memory['id'] }}"
                                data-price="{{ $memory['price'] }}">
                            {{ $memory['ram'] }} / {{ $memory['storage'] }}
                            <span class="text-xs block">Rp {{ number_format($memory['price'], 0, ',', '.') }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            
            <!-- Pilihan Warna -->
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700 block mb-2">Pilih Warna:</label>
                <div class="flex gap-3" id="color-options-{{ $product->id }}">
                    @php
                        $colorOptions = json_decode($product->color_options, true);
                    @endphp
                    @foreach($colorOptions as $index => $color)
                        <button type="button"
                                class="color-btn w-10 h-10 rounded-full border-2 transition {{ $index === 0 ? 'border-orange-500 ring-2 ring-orange-300' : 'border-gray-300 hover:border-orange-400' }}"
                                style="background: {{ $color['class'] }}; background-size: cover;"
                                data-product="{{ $product->id }}"
                                data-color="{{ $color['name'] }}"
                                title="{{ $color['name'] }}">
                        </button>
                    @endforeach
                </div>
                <p class="text-sm text-gray-600 mt-2" id="selected-color-text-{{ $product->id }}">
                    Warna terpilih: <span class="font-semibold">{{ $colorOptions[0]['name'] ?? '-' }}</span>
                </p>
            </div>
            
            <!-- Harga Dinamis -->
            <p class="text-orange-600 text-3xl font-bold mt-4" id="price-display-{{ $product->id }}">
                Rp {{ number_format($memoryOptions[0]['price'] ?? $product->price, 0, ',', '.') }}
            </p>
            
            <!-- Quantity -->
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700 block mb-2">Jumlah:</label>
                <div class="flex items-center gap-2">
                    <button type="button" class="qty-minus w-8 h-8 bg-gray-200 rounded-lg hover:bg-gray-300" data-product="{{ $product->id }}">-</button>
                    <input type="number" id="qty-{{ $product->id }}" class="qty-input w-20 text-center border rounded-lg py-1" value="1" min="1" max="10">
                    <button type="button" class="qty-plus w-8 h-8 bg-gray-200 rounded-lg hover:bg-gray-300" data-product="{{ $product->id }}">+</button>
                </div>
            </div>
            
            <!-- Hidden form untuk add to cart -->
            <form id="cart-form-{{ $product->id }}" action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-6">
                @csrf
                <input type="hidden" name="memory" id="form-memory-{{ $product->id }}" value="{{ $memoryOptions[0]['id'] ?? '' }}">
                <input type="hidden" name="color" id="form-color-{{ $product->id }}" value="{{ $colorOptions[0]['name'] ?? '' }}">
                <input type="hidden" name="quantity" id="form-quantity-{{ $product->id }}" value="1">
                <button type="submit" class="w-full bg-orange-600 text-white py-3 rounded-lg font-semibold hover:bg-orange-700 transition">
                    🛒 Add To Cart
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($products as $product)
            // Memory selection
            const memoryBtns{{ $product->id }} = document.querySelectorAll('#memory-options-{{ $product->id }} .memory-btn');
            const priceDisplay{{ $product->id }} = document.getElementById('price-display-{{ $product->id }}');
            const formMemory{{ $product->id }} = document.getElementById('form-memory-{{ $product->id }}');
            
            memoryBtns{{ $product->id }}.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all memory buttons
                    memoryBtns{{ $product->id }}.forEach(b => {
                        b.classList.remove('bg-orange-600', 'text-white', 'border-orange-600');
                        b.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    // Add active class to clicked button
                    this.classList.add('bg-orange-600', 'text-white', 'border-orange-600');
                    this.classList.remove('bg-gray-100', 'text-gray-700');
                    
                    // Update price
                    const price = this.dataset.price;
                    priceDisplay{{ $product->id }}.innerHTML = 'Rp ' + parseInt(price).toLocaleString('id-ID');
                    
                    // Update form
                    formMemory{{ $product->id }}.value = this.dataset.memory;
                });
            });
            
            // Color selection
            const colorBtns{{ $product->id }} = document.querySelectorAll('#color-options-{{ $product->id }} .color-btn');
            const colorText{{ $product->id }} = document.querySelector('#selected-color-text-{{ $product->id }} span');
            const formColor{{ $product->id }} = document.getElementById('form-color-{{ $product->id }}');
            
            colorBtns{{ $product->id }}.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all color buttons
                    colorBtns{{ $product->id }}.forEach(b => {
                        b.classList.remove('border-orange-500', 'ring-2', 'ring-orange-300');
                        b.classList.add('border-gray-300');
                    });
                    // Add active class to clicked button
                    this.classList.add('border-orange-500', 'ring-2', 'ring-orange-300');
                    this.classList.remove('border-gray-300');
                    
                    // Update color text
                    colorText{{ $product->id }}.innerHTML = this.dataset.color;
                    
                    // Update form
                    formColor{{ $product->id }}.value = this.dataset.color;
                });
            });
            
            // Quantity controls
            const qtyInput{{ $product->id }} = document.getElementById('qty-{{ $product->id }}');
            const formQty{{ $product->id }} = document.getElementById('form-quantity-{{ $product->id }}');
            const minusBtn{{ $product->id }} = document.querySelector('#qty-{{ $product->id }}').parentElement.querySelector('.qty-minus');
            const plusBtn{{ $product->id }} = document.querySelector('#qty-{{ $product->id }}').parentElement.querySelector('.qty-plus');
            
            if (minusBtn{{ $product->id }}) {
                minusBtn{{ $product->id }}.addEventListener('click', function() {
                    let val = parseInt(qtyInput{{ $product->id }}.value);
                    if (val > 1) {
                        qtyInput{{ $product->id }}.value = val - 1;
                        formQty{{ $product->id }}.value = val - 1;
                    }
                });
            }
            
            if (plusBtn{{ $product->id }}) {
                plusBtn{{ $product->id }}.addEventListener('click', function() {
                    let val = parseInt(qtyInput{{ $product->id }}.value);
                    if (val < 10) {
                        qtyInput{{ $product->id }}.value = val + 1;
                        formQty{{ $product->id }}.value = val + 1;
                    }
                });
            }
            
            qtyInput{{ $product->id }}.addEventListener('change', function() {
                let val = parseInt(this.value);
                if (isNaN(val) || val < 1) val = 1;
                if (val > 10) val = 10;
                this.value = val;
                formQty{{ $product->id }}.value = val;
            });
        @endforeach
    });
</script>
@endsection