<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Reporte
 *
 * @property $id_reporte
 * @property $id_usuario_reportado
 * @property $id_usuario_reporta
 * @property $motivo
 * @property $estado
 * @property $fecha
 *
 * @property Usuario $usuario
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Reporte extends Model
{
        protected $table = 'reporte';
        protected $primaryKey = 'id_reporte';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_reporte', 'id_usuario_reportado', 'id_usuario_reporta', 'motivo', 'estado', 'fecha'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usuario_reportado', 'id_usuario');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuarioReporta()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_usuario_reporta', 'id_usuario');
    }
    
}
