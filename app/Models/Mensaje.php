<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mensaje extends Model
{
   use HasFactory;

    /**
     * Define la tabla asociada al modelo.
     * Aunque por convención se infiere 'mensajes', es buena práctica especificarlo.
     */
    protected $table = 'mensajes';

    /**
     * Los atributos que se pueden asignar masivamente (Mass Assignable).
     * Esto permite usar Mensaje::create([...]).
     */
    protected $fillable = [
        'nombre',
        'email',
        'mensaje',
    ];

    
}
