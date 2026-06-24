<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\JobApplication;

class Job extends Model
{
    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'id_categoria', 'titulo', 'descripcion', 'precio_min', 'precio_max', 'zona_servicio', 'estado', 'fecha_creacion'];
    protected $casts = [
        'fecha_creacion' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function categoria()
    {
        return $this->belongsTo(JobCategory::class, 'id_categoria', 'id_categoria');
    }

    public function solicitudservicios()
    {
        return $this->hasMany(JobApplication::class, 'id_servicio', 'id_servicio');
    }

    public function multimediaservicios()
    {
        return $this->hasMany(Multimediaservicio::class, 'id_servicio', 'id_servicio');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'id_servicio', 'id_servicio');
    }
}
