<?php

namespace Database\Factories;

use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Detallefactura>
 */
class DetalleFacturaFactory extends Factory
{
    protected $model = \App\Models\Detallefactura::class;
    
 public function definition(): array
    {
        $cantidad = $this->faker->numberBetween(1, 5);
        $precio = $this->faker->randomFloat(2, 100, 500);

        return [
            'factura_id' => Factura::factory(), // Relación
            'producto_id' => Producto::factory(), // Relación
            'cantidad' => $cantidad,
            'subtotal' => $cantidad * $precio,
            'registrado_por' => $this->faker->name(),
        ];
 }
}
