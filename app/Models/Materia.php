<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo',
        'creditos',
        'carrera_id',
    ];

    protected $casts = [
        'creditos' => 'integer',
    ];

    // Relaciones
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'carrera_id');
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'materia_id');
    }
}
