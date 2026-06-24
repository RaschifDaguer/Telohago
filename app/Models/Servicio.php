<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Servicio
 *
 * @property $id_servicio
 * @property $id_usuario
 * @property $id_categoria
 * @property $titulo
 * @property $descripcion
 * @property $precio_min
 * @property $precio_max
 * @property $zona_servicio
 * @property $estado
 * @property $fecha_creacion
 *
 * @property Usuario $usuario
 * @property Categorium $categorium
 * @property Multimediaservicio[] $multimediaservicios
 * @property Solicitudservicio[] $solicitudservicios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Servicio extends Model
{
        protected $table = 'servicio';
        protected $primaryKey = 'id_servicio';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_servicio', 'id_usuario', 'id_categoria', 'titulo', 'descripcion', 'precio_min', 'precio_max', 'zona_servicio', 'estado', 'fecha_creacion'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usuario', 'id_usuario');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categorium()
    {
        return $this->belongsTo(\App\Models\Categorium::class, 'id_categoria', 'id_categoria');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function multimediaservicios()
    {
        return $this->hasMany(\App\Models\Multimediaservicio::class, 'id_servicio', 'id_servicio');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function solicitudservicios()
    {
        return $this->hasMany(\App\Models\Solicitudservicio::class, 'id_servicio', 'id_servicio');
    }
    
}
