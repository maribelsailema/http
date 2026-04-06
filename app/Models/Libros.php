<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libros extends Model
{
    protected $table = 'libros';
    protected $primaryKey = 'idLibro';
    protected $keyType = 'string';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idLibro',
        'titulo',
        'anio_publicacion',
        'id_autor'
    ];

    public function autor()
    {
        return $this->belongsTo(
            Autores::class,   // modelo
            'id_autor',       // FK en libros
            'idAutor'         // PK en autores
        );
    }
}