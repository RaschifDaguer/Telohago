<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Mensaje
 *
 * @property $id_mensaje
 * @property $id_chat
 * @property $id_emisor
 * @property $mensaje
 * @property $tipo_mensaje
 * @property $archivo_url
 * @property $fecha_envio
 * @property $leido
 * @property $editado
 *
 * @property Chat $chat
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Mensaje extends Model
{
        protected $table = 'mensaje';
        protected $primaryKey = 'id_mensaje';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_mensaje', 'id_chat', 'id_emisor', 'mensaje', 'tipo_mensaje', 'archivo_url', 'fecha_envio', 'leido', 'editado'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function chat()
    {
        return $this->belongsTo(\App\Models\Chat::class, 'id_chat', 'id_chat');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'id_emisor', 'id_usuario');
    }
    
}
