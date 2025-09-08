<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
protected $fillable = [
    'firstname',
    'lastname',
    'country',
    'address',
    'zipcode',
    'phonenumber',
    'email',
    'payment_type',
    'status',
];

public function items()
{
    return $this->hasMany(OrderItem::class);
}



}
