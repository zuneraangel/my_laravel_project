<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class Order extends Model
{
    protected $fillable = [
       'user_id', 'order_number', 'customer_name', 'customer_phone', 'customer_email',
        'customer_address', 'notes', 'total_amount', 'status',
    ];
    
    public function user()
{
    return $this->belongsTo(User::class);
}
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(uniqid());
    }
}
