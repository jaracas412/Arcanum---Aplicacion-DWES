<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';
    protected $fillable = ['usuario_id', 'clase_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function clase()
    {
        return $this->belongsTo(Clase::class);
    }
}
