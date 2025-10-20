<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
        use HasFactory;

       protected $table='masters';
       protected $primarykey='id';
    

     ////todos los campos de la tabla
    protected $fillable = [
            'id',
            'conjunto',
            'id_usuario',
            'id_vendedor',
            'id_bodega',
            'nivel_precio',
            'descripcion',
            'tipo',
            'activo'
    ];
    
}
