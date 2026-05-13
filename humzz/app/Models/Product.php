<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'old_price', 'sku',
        'category', 'brand', 'specifications', 'colors', 'variants',
        'stock', 'image_url', 'gallery', 'is_active', 'is_featured', 'views',
        'memory_options', 'color_options', 'selected_memory', 'selected_color'
    ];
    
    protected $casts = [
        'specifications' => 'array',
        'colors' => 'array',
        'variants' => 'array',
        'gallery' => 'array',
        'memory_options' => 'array',
        'color_options' => 'array',
        'price' => 'integer',
        'old_price' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean'
    ];
    
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
    
    public function getDiscountPercentAttribute()
    {
        if ($this->old_price && $this->old_price > $this->price) {
            return round((($this->old_price - $this->price) / $this->old_price) * 100);
        }
        return 0;
    }
}