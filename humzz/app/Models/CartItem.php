<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'cart_id', 'product_id', 'product_name', 'variant', 'color', 
        'quantity', 'price', 'subtotal', 'additional_data'
    ];
    
    protected $casts = [
        'additional_data' => 'array',
        'price' => 'integer',
        'subtotal' => 'integer',
        'quantity' => 'integer'
    ];
    
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}