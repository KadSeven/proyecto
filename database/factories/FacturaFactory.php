<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacturaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fecha'          => $this->faker->date(),
            'cliente_id'     => Cliente::factory(),
            'tipopago'       => $this->faker->randomElement(['contado', 'credito']),
            'saldopendiente' => 0,
            'total'          => 0,
            'estado'         => 'pendiente',
            'registrado_por' => $this->faker->name(),
        ];
    }
}