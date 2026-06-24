<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Resena
 *
 * @property $id_resena
 * @property $id_solicitud
 * @property $id_cliente
 * @property $id_trabajador
 * @property $puntuacion
 * @property $comentario
 * @property $respuesta
 * @property $fecha
 *
 * @property Solicitudservicio $solicitudservicio
 * @property Usuario $usuario
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Resena extends Model
{
        protected $table = 'resena';
        protected $primaryKey = 'id_resena';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_resena', 'id_solicitud', 'id_cliente', 'id_trabajador', 'puntuacion', 'comentario', 'respuesta', 'fecha'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function solicitudservicio()
    {
        return $this->belongsTo(\App\Models\Solicitudservicio::class, 'id_solicitud', 'id_solicitud');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuarioCliente()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_cliente', 'id_usuario');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuarioTrabajador()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_trabajador', 'id_usuario');
    }
    
}
