<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'address',
        'house_detail',
        'pincode',
        'name',
        'phone_code',
        'phone',
        'use_my_number',
        'label',
        'latitude',
        'longitude',
    ];


    public function user()
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function getFullAddressAttribute()
    {
        return "{$this->address}, {$this->house_detail}, {$this->pincode}";
    }

    public function getFormattedPhoneAttribute()
    {
        return "{$this->phone_code} {$this->phone}";
    }
}
