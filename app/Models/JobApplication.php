<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'solicitudservicio';
    protected $primaryKey = 'id_solicitud';
    public $timestamps = false;
    protected $fillable = ['id_cliente', 'id_servicio', 'fecha_solicitud', 'estado', 'direccion_trabajo', 'descripcion_extra', 'detalles_finales', 'fotos_finales'];
    protected $casts = [
        'fecha_solicitud' => 'datetime',
        'fotos_finales' => 'array',
    ];

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'id_cliente', 'id_usuario');
    }

    public function servicio()
    {
        return $this->belongsTo(Job::class, 'id_servicio', 'id_servicio');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'id_solicitud', 'id_solicitud');
    }

    public function historialestados()
    {
        return $this->hasMany(Historialestado::class, 'id_solicitud', 'id_solicitud');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_solicitud', 'id_solicitud');
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class, 'id_solicitud', 'id_solicitud');
    }

    public function resena()
    {
        return $this->hasOne(Resena::class, 'id_solicitud', 'id_solicitud');
    }
}
