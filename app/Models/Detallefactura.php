<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detallefactura extends Model
{
 use HasFactory;
 protected $table = 'detalle_factura';
 protected $primaryKey = 'id';

    protected $fillable = [
        'factura_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'registradopor'
    ];
    

 // Relación con Factura (muchos a uno)

 public function factura()
 {
 return $this->belongsTo(Factura::class);
 }

 // Relación con Producto (muchos a uno)

 public function producto()
 {
 return $this->belongsTo(Producto::class);
 }
 
}

