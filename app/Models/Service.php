<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'nama_layanan', 'harga_per_kg', 'estimasi_hari', 'keterangan'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}