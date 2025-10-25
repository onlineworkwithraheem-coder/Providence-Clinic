<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScientificApparatus extends Model
{
    use HasFactory;

    // The table name is now correctly plural
    protected $table = 'scientific_apparatuses';

    protected $fillable = [
        'name',
        'category',
        'description',
        'specifications',
        'price',
        'stock_quantity',
        'image',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    // Accessor for image URL
public function getImageUrlAttribute()
{
    // If custom image URL is provided, use it
    if ($this->image && filter_var($this->image, FILTER_VALIDATE_URL)) {
        return $this->image;
    }
    
    // If local image filename is provided
    if ($this->image) {
        return asset('storage/images/apparatus/' . $this->image);
    }
    
    // Default placeholder based on category
    $placeholders = [
        'Laboratory Equipment' => 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
        'Cardiology' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
        'Vital Signs' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
        'Examination Equipment' => 'https://images.unsplash.com/photo-1669930605340-801a0be1f5a3?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=735',
    ];
    
    return $placeholders[$this->category] ?? 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80';
}
}