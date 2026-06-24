<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Multimediaservicio
 *
 * @property $id_multimedia
 * @property $id_servicio
 * @property $tipo
 * @property $url
 *
 * @property Servicio $servicio
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Multimediaservicio extends Model
{
        protected $table = 'multimediaservicio';
        protected $primaryKey = 'id_multimedia';
        public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_multimedia', 'id_servicio', 'tipo', 'url'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function servicio()
    {
        return $this->belongsTo(\App\Models\Servicio::class, 'id_servicio', 'id_servicio');
    }
    
}
