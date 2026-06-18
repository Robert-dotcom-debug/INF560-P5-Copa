<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Sitio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titulo',
        'url',
        'categoria',
        'descripcion',
        'destacado',
    ];

    protected $casts = [
        'destacado' => 'boolean',
    ];

    public const CATEGORIAS = [
        'Educación',
        'Herramientas',
        'Noticias',
        'Entretenimiento',
        'Redes sociales',
        'Otros',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}