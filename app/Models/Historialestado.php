<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Historialestado
 *
 * @property $id_historial
 * @property $id_solicitud
 * @property $estado
 * @property $fecha
 *
 * @property Solicitudservicio $solicitudservicio
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Historialestado extends Model
{
        protected $table = 'historialestado';
        protected $primaryKey = 'id_historial';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_historial', 'id_solicitud', 'estado', 'fecha'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function solicitudservicio()
    {
        return $this->belongsTo(\App\Models\Solicitudservicio::class, 'id_solicitud', 'id_solicitud');
    }
    
}
