<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customers;
use App\Models\OrderItems;

class Orders extends Model
{
    use HasFactory;

    // Tên bảng (nếu khác với mặc định 'orders')
    protected $table = 'orders';

    // Các cột được phép gán hàng loạt (mass assignment)
    protected $fillable = [
        'customers_id',
        'total_price',
        'status',
        'shipping_address',
        'note',
    ];

    /**
     * 🔗 Quan hệ: 1 Order thuộc về 1 User
     */
    public function customer()
    {
        return $this->belongsTo(Customers::class, 'customers_id');
    }

    /**
     * 🔗 Quan hệ: 1 Order có thể có nhiều OrderItem (nếu bạn có bảng chi tiết đơn hàng)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'order_id');
    }
}
