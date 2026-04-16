<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntregaData extends Model
{
    use HasFactory;

    protected $table = 'entrega_datos';

    protected $fillable = [
        'user_id',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'direccion',
        'ciudad',
        'codigo_postal',
        'pais',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
