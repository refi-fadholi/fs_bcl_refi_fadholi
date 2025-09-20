<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    protected $fillable = ['no_tracking','tgl_pengiriman','asal','tujuan','status','no_armada'];


    public function barangs()
    {
       return $this->hasMany(Barang::class);
    }
    
    
    public function armadas()
    {
       return $this->belongsTo(Armada::class);
    }
}
