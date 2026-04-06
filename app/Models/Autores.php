<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autores extends Model
{
    protected $table = 'autores';
    protected $primaryKey = 'idAutor';
    protected $keyType = 'string';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idAutor',
        'nombre',
        'apellido',
        'correo'
    ];

    public function libros()
    {
        return $this->hasMany(
            Libros::class,   // modelo
            'id_autor',      // FK en libros
            'idAutor'        // PK en autores
        );
    }
}