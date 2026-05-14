<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'precio_venta',
        'descripcion',
        'stock',
        'stock_minimo',
        'imagen',
        'estado',
        'registrado_por',
    ];

    public function detallefacturas()
    {
        return $this->hasMany(Detallefactura::class, 'producto_id');
    }
}