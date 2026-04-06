<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Bodega;

class Bodega extends Model
{
    protected $table='bodega';
    protected $primaryKey='id';
    protected $keyType='string';

    public $autoincrementing=false;
    public $timestamps=false;

    protected $fillable=[
    'id',
    'nombre',
    'ubicacion'
    ];

public function productos()
{
    return $this->belongsToMany(
        Producto::class,
        'bodega_producto',
        'id_bodega',
        'id_producto'
    );
}
}
