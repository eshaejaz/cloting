<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // If your table is "carts", you can omit this. Keep it if the table name differs.
    // protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'size',
        'custom_size'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
