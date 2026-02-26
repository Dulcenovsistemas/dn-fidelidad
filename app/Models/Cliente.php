<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'qr_token',
        'compras_ciclo',
        'compras_totales',
        'recompensas_disponibles',
        'wallet_object_id'
    ];

    protected $attributes = [
        'compras_ciclo' => 0,
        'compras_totales' => 0,
        'recompensas_disponibles' => 0,
    ];

    /** Generar QR automáticamente al crear el cliente */
    protected static function booted()
    {
        static::creating(function ($cliente) {
            if (empty($cliente->qr_token)) {
                $cliente->qr_token = (string) Str:: uuid();
            }
        });
    }


    /**Relacion de movimientos */
    public function movimientos()
    {
        return $this->hasMany(MovimientosFidelidad::class);
    }
}
