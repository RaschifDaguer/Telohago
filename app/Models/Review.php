<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'resena';
    protected $primaryKey = 'id_resena';
    public $timestamps = false;
    protected $fillable = ['id_solicitud', 'id_cliente', 'id_trabajador', 'puntuacion', 'comentario', 'respuesta', 'fecha'];

    public function solicitudservicio()
    {
        return $this->belongsTo(JobApplication::class, 'id_solicitud', 'id_solicitud');
    }

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'id_cliente', 'id_usuario');
    }

    public function trabajador()
    {
        return $this->belongsTo(Usuario::class, 'id_trabajador', 'id_usuario');
    }
}
