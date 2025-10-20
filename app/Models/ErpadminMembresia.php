<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpadminMembresia extends Model
{
    protected $connection = 'sqlsrv_erp';
     protected $table = 'ERPADMIN.MEMBRESIA'; 
     protected $primarykey=['GRUPO','USUARIO'];
     protected $keyType = 'string';
     public $incrementing = false;
     public $timestamps = false;


         protected $fillable = [
                            'GRUPO',
                            'USUARIO',
                        ];
}
