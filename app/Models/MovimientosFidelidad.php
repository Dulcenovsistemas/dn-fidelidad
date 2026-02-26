<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;

class MovimientosFidelidad extends Model
{
    protected $table = 'movimientos_fidelidad';

    protected $fillable = [
        'cliente_id',
        'tipo',
        'cantidad',
        'descripcion'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
