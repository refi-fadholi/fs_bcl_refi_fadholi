<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
protected $fillable = ['no_armada','tipe_kendaraan','ketersediaan','kapasitas'];


public function shipments()
{
return $this->hasMany(Pengiriman::class);
}


public function bookings()
{
return $this->hasMany(Booking::class);
}


public function checkins()
{
return $this->hasMany(Checkin::class);
}
}
