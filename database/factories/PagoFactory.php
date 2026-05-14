<?php

namespace Database\Factories;

use App\Models\Factura;
use App\Models\Metodopago;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'factura_id'     => Factura::factory(),
            'metodo_pago_id' => Metodopago::factory(),
            'monto'          => $this->faker->randomFloat(2, 50, 500),
            'fecha_pago'     => $this->faker->date(),
            'registrado_por' => $this->faker->name(),
        ];
    }
}