<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Solicitudservicio
 *
 * @property $id_solicitud
 * @property $id_cliente
 * @property $id_servicio
 * @property $fecha_solicitud
 * @property $estado
 * @property $direccion_trabajo
 * @property $descripcion_extra
 *
 * @property Usuario $usuario
 * @property Usuario $cliente
 * @property Servicio $servicio
 * @property Chat $chat
 * @property Historialestado[] $historialestados
 * @property Pago $pago
 * @property Resena $resena
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Solicitudservicio extends Model
{
        protected $table = 'solicitudservicio';
        protected $primaryKey = 'id_solicitud';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_solicitud', 'id_cliente', 'id_servicio', 'fecha_solicitud', 'estado', 'direccion_trabajo', 'descripcion_extra', 'detalles_finales', 'fotos_finales'];

    protected $casts = [
        'fotos_finales' => 'array',
    ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_cliente', 'id_usuario');
    }

    public function cliente()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_cliente', 'id_usuario');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function servicio()
    {
        return $this->belongsTo(\App\Models\Servicio::class, 'id_servicio', 'id_servicio');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function chat()
    {
        return $this->hasOne(\App\Models\Chat::class, 'id_solicitud', 'id_solicitud');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function historialestados()
    {
        return $this->hasMany(\App\Models\Historialestado::class, 'id_solicitud', 'id_solicitud');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pago()
    {
        return $this->hasOne(\App\Models\Pago::class, 'id_solicitud', 'id_solicitud');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function resena()
    {
        return $this->hasOne(\App\Models\Resena::class, 'id_solicitud', 'id_solicitud');
    }
    
}
