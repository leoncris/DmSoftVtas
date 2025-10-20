<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /////////////////////la siguiente logica creara el usuario como Login en SQL
     protected static function booted()
    {
        static::created(function ($user) {
             try {
                $loginName = $user->name ?? $user->email;
                $password = 'Miseguridad$0';
                $schemaName = $loginName;

                // Usamos la conexión 'sqlsrv_erp'
                DB::connection('sqlsrv_erp')->statement("CREATE LOGIN [$loginName] WITH PASSWORD = '$password'");
                DB::connection('sqlsrv_erp')->statement("CREATE USER [$loginName] FOR LOGIN [$loginName]");
                DB::connection('sqlsrv_erp')->statement("CREATE SCHEMA [$schemaName] AUTHORIZATION [$loginName]");
                DB::connection('sqlsrv_erp')->statement("ALTER ROLE db_owner ADD MEMBER [$loginName]");
                DB::connection('sqlsrv_erp')->statement("ALTER USER [$loginName] WITH DEFAULT_SCHEMA = [$schemaName]");

                 //  2. Guardar EN LA TABLA ERPADMIN.USUARIOS
            \App\Models\ErpadminUsuario::create([
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'activo' => $user->activo,
                        'USUARIO' => $user->name,
                        'NOMBRE'=> $user->username,
                        'TIPO'=>'U',
                        'ACTIVO'=>'S',
                        'REQ_CAMBIO_CLAVE'=>'N',
                        'FRECUENCIA_CLAVE'=>'0',
                        'FECHA_ULT_CLAVE'=>'2025-10-10 00:00:00.000',
                        'MAX_INTENTOS_CONEX'=>'5',
                        'CLAVE'=>'FF3B422E0EB062E244005400C1001B008A0016009800030032005A00FB00009721FE',
                        'CORREO_ELECTRONICO'=>$user->email,
                        'TIPO_ACCESO'=>'T',
            ]);



                 //  3. Guardar también tabla MEMBRESIA PARA METERLO A UN GRUPO EN EL ERP
            \App\Models\ErpadminMembresia::create([
                        'GRUPO' => 'DMVENTAS',
                        'USUARIO' => $user->name,
            ]);

            
            } catch (\Exception $e) {
                Log::error("Error al crear usuario SQL o guardar en tabla secundaria: " . $e->getMessage());
            }

        });
    }


}
