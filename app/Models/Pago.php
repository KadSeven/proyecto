<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pago extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagos';

    protected $fillable = [
        'factura_id',
        'metodo_pago_id',
        'monto',
        'fecha_pago',
        'registrado_por',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'factura_id')->withTrashed();
    }

    public function metodoPago()
    {
        return $this->belongsTo(Metodopago::class, 'metodo_pago_id');
    }
}