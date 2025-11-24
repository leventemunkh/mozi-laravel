<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mozi extends Model
{
    use HasFactory;

    protected $table = 'mozik';

    protected $fillable = ['nev', 'varos', 'ferohely'];

    public $timestamps = false;

    public function eloadasok()
    {
        return $this->hasMany(Eloadas::class, 'moziid', 'id');
    }
}
