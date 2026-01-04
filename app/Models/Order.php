<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['film_id', 'nama', 'studio', 'jam', 'jumlah'];
    public $timestamps = false;
}
