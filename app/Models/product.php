<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model Produk
class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi secara mass assignment.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    /**
     * Relasi many-to-many dengan Category.
     * Satu produk bisa memiliki banyak kategori.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category');
    }
}