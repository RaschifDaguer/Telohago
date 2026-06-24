<?php

namespace App\Models;

use App\Models\JobApplication;
use App\Models\Resena;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class Usuario
 *
 * @property $id_usuario
 * @property $nombre
 * @property $apellido
 * @property $correo
 * @property $correo_laboral
 * @property $contrasena
 * @property $telefono
 * @property $direccion
 * @property $zona
 * @property $latitud
 * @property $longitud
 * @property $foto_perfil
 * @property $es_cliente
 * @property $es_trabajador
 * @property $es_admin
 * @property $estado
 * @property $fecha_registro
 * @property $ultimo_login
 *
 * @property Mensaje[] $mensajes
 * @property Reporte[] $reportesEnviados
 * @property Reporte[] $reportesRecibidos
 * @property Resena[] $resenasCliente
 * @property Resena[] $resenasTrabajador
 * @property Servicio[] $servicios
 * @property Solicitudservicio[] $solicitudservicios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_usuario', 'nombre', 'apellido', 'correo', 'correo_laboral', 'google_id', 'contrasena', 'telefono', 'direccion', 'zona', 'latitud', 'longitud', 'foto_perfil', 'google_avatar', 'google_access_token', 'google_refresh_token', 'es_cliente', 'es_trabajador', 'es_admin', 'estado', 'fecha_registro', 'ultimo_login', 'fecha_nacimiento', 'experiencia', 'habilidades', 'empresa', 'sitio_web', 'carnet_numero', 'carnet_foto', 'documentos_trabajador'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = ['contrasena', 'google_access_token', 'google_refresh_token'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    /**
     * Get the password for authentication.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mensajes()
    {
        return $this->hasMany(\App\Models\Mensaje::class, 'id_usuario', 'id_emisor');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reportesRecibidos()
    {
        return $this->hasMany(\App\Models\Reporte::class, 'id_usuario', 'id_usuario_reportado');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reportesEnviados()
    {
        return $this->hasMany(\App\Models\Reporte::class, 'id_usuario', 'id_usuario_reporta');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function resenasCliente()
    {
        return $this->hasMany(\App\Models\Resena::class, 'id_usuario', 'id_cliente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function resenasTrabajador()
    {
        return $this->hasMany(\App\Models\Resena::class, 'id_usuario', 'id_trabajador');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function servicios()
    {
        return $this->hasMany(\App\Models\Servicio::class, 'id_usuario', 'id_usuario');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function solicitudservicios()
    {
        return $this->hasMany(JobApplication::class, 'id_cliente', 'id_usuario');
    }
    
    /**
     * Recalculate and save the average rating for the worker.
     *
     * @return bool
     */
    public function updateAverageRating()
    {
        $stats = Resena::where('id_trabajador', $this->id_usuario)
            ->selectRaw('AVG(puntuacion) as average, COUNT(*) as total')
            ->first();

        $this->puntuacion_promedio = $stats->average ? round($stats->average, 2) : 0;
        $this->total_resenas = $stats->total ?? 0;

        return $this->save();
    }
}
