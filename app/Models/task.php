<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class task extends Model
{
    //
    protected $fillable=[
        'nombre',
        'mail',
        'calificacion',
        'comentarios',
        'codigo_kiwi'
    ];
}
