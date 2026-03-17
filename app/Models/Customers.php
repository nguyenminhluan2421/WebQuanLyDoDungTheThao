<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    use HasFactory;

    // Table customers
    protected $fillable = [
        'acc_id',
        'fullname',
        'address', 
        'phone_number', 
        'dob',
    ];

    // Quan hệ với Users
    public function user()
    {
        return $this->belongsTo(User::class, 'acc_id');
    }
}
