<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Chat
 *
 * @property $id_chat
 * @property $id_solicitud
 * @property $fecha_creacion
 * @property $activo
 *
 * @property Solicitudservicio $solicitudservicio
 * @property Mensaje[] $mensajes
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Chat extends Model
{
        protected $table = 'chat';
        protected $primaryKey = 'id_chat';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_chat', 'id_solicitud', 'fecha_creacion', 'activo'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function solicitudservicio()
    {
        return $this->belongsTo(\App\Models\Solicitudservicio::class, 'id_solicitud', 'id_solicitud');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mensajes()
    {
        return $this->hasMany(\App\Models\Mensaje::class, 'id_chat', 'id_chat');
    }
    
}
