<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id', 'service_id', 'berat_kg', 
        'total_harga', 'status', 'tanggal_masuk', 
        'tanggal_selesai', 'catatan'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getProgressAttribute()
    {
        return match($this->status) {
            'antrian'     => 10,
            'mencuci'     => 35,
            'pengeringan' => 65,
            'setrika'     => 85,
            'selesai'     => 100,
            'diambil'     => 100,
            default       => 0
        };
    }
}