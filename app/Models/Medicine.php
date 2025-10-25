<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $table = 'medicines'; // This should be correct

    protected $fillable = [
        'code',
        'name',
        'type',
        'category',
        'description',
        'price',
        'stock_quantity',
        'expiry_date',
        'manufacturer',
        'image',
        'requires_prescription'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'expiry_date' => 'date',
        'requires_prescription' => 'boolean',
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
        return asset('storage/images/medicines/' . $this->image);
    }
    
    // Default placeholder based on category
    $placeholders = [
        'Antibiotic' => 'https://plus.unsplash.com/premium_photo-1672759454827-a35bbef98f77?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1416',
        'Pain Relief' => 'https://images.unsplash.com/photo-1640967378700-e3ea0552a4d0?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170',
        'Diabetes' => 'https://images.unsplash.com/photo-1599814516324-66aa0bf16425?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1074',
        'Cholesterol' => 'https://plus.unsplash.com/premium_photo-1718955640532-136a3c841440?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1032',
        'Supplement' => 'https://plus.unsplash.com/premium_photo-1668087352456-8d15bbefdacf?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170',
    ];
    
    return $placeholders[$this->category] ?? 'https://images.unsplash.com/photo-1593824261342-fd6ee146f73d?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=735';
}
}