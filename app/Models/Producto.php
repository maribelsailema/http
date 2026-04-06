<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Bodega;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id';
    protected $keyType = 'string';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nombre',
        'cantidad',
        'stock',
        'precio'

    ];

    public function bodegas()
    {
        return $this->belongsToMany(
            Bodega::class,
            'bodega_producto', // tabla pivote
            'id_producto',     // FK de producto en pivote
            'id_bodega'        // FK de bodega en pivote
        );
    }
}