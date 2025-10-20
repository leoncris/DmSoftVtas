<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpadminUsuario extends Model
{
    
    
     protected $connection = 'sqlsrv_erp';
     protected $table = 'ERPADMIN.USUARIO'; 
     protected $primarykey='USUARIO';
     protected $keyType = 'string';
     public $incrementing = false;
     public $timestamps = false;

     /////sobre la base de datos del ERP crear un grupo de usuarios 

    protected $fillable = [
                        'USUARIO',
                        'NOMBRE',
                        'TIPO',
                        'ACTIVO',
                        'REQ_CAMBIO_CLAVE',
                        'FRECUENCIA_CLAVE',	
                        'FECHA_ULT_CLAVE',
                        'MAX_INTENTOS_CONEX',
                        'CLAVE',
                        'CORREO_ELECTRONICO',
                        'TIPO_ACCESO',
                    ];
}
