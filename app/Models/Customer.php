<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama', 'no_hp', 'alamat', 'member'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}