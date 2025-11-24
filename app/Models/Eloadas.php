<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eloadas extends Model
{
    use HasFactory;

    protected $table = 'eloadasok';

    protected $fillable = ['filmid', 'moziid', 'datum', 'nezoszam', 'bevetel'];

    public $timestamps = false;

    protected $casts = [
        'datum' => 'date',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'filmid', 'id');
    }

    public function mozi()
    {
        return $this->belongsTo(Mozi::class, 'moziid', 'id');
    }
}
