<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stasiun extends Model
{
    use HasFactory;
    protected $table = 'stasiun';
    protected $fillable = ['nama_stasiun'];

    public function ruteKereta()
    {
        return $this->hasMany(RuteKereta::class);
    }
}
