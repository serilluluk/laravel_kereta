<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuteKereta extends Model
{
    use HasFactory;
    protected $table = 'rute_kereta';
    protected $fillable = [
        'kereta_id', 'stasiun_id', 'waktu_keberangkatan', 'waktu_kedatangan',
    ];

    public function kereta()
    {
        return $this->belongsTo(Kereta::class);
    }
    public function stasiun()
    {
        return $this->belongsTo(Stasiun::class);
    }

}
