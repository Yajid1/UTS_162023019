<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi secara mass assignment.
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi many-to-many dengan Product.
     * Satu kategori bisa memiliki banyak produk.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_category');
    }
}
