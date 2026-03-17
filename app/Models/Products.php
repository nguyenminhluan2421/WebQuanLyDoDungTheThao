<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categories;

class Products extends Model
{
    use HasFactory;

    // Table product
    protected $fillable = [
        'name',
        'slug',
        'description', 
        'category_id', 
        'images',
        'price',
        'quantity',
    ];

    // Quan hệ với Category
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'product_id');
    }

}
?>