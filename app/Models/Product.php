<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'price', 'stock', 'description'];

    protected $casts = ['price' => 'decimal:2', 'stock' => 'integer'];
    public function category() { return $this->belongsTo(Category::class); }
    public function scopeSearch($query, string $term) {
        return $query->where(function ($query) use ($term) {
            $query->where('name', 'like', '%'.$term.'%')->orWhere('description', 'like', '%'.$term.'%');
        });
    }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
