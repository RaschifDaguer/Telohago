<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'mensaje';
    protected $primaryKey = 'id_mensaje';
    public $timestamps = false;
    protected $fillable = ['id_chat', 'id_emisor', 'mensaje', 'tipo_mensaje', 'archivo_url', 'fecha_envio', 'leido', 'editado'];

    public function chat()
    {
        return $this->belongsTo(Chat::class, 'id_chat', 'id_chat');
    }

    public function emisor()
    {
        return $this->belongsTo(Usuario::class, 'id_emisor', 'id_usuario');
    }
}
