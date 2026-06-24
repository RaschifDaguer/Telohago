<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Pago
 *
 * @property $id_pago
 * @property $id_solicitud
 * @property $monto
 * @property $estado
 * @property $metodo_pago
 * @property $fecha_pago
 * @property $transaccion_id
 *
 * @property Solicitudservicio $solicitudservicio
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Pago extends Model
{
        protected $table = 'pago';
        protected $primaryKey = 'id_pago';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_pago', 'id_solicitud', 'monto', 'estado', 'metodo_pago', 'fecha_pago', 'transaccion_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function solicitudservicio()
    {
        return $this->belongsTo(\App\Models\Solicitudservicio::class, 'id_solicitud', 'id_solicitud');
    }
    
}
