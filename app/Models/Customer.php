<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'acc_id',
        'fullname',
        'address',
        'phone_number',
        'dob',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'acc_id');
    }
}
