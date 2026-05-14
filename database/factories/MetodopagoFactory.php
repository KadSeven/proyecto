<?php

namespace Database\Factories;

use App\Models\Metodopago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Metodopago>
 */
class MetodopagoFactory extends Factory
{
    protected $model = Metodopago::class;

    public function definition(): array
    {
        return [
            'tipo'           => $this->faker->randomElement(['efectivo', 'tarjeta', 'transferencia', 'cheque']),
            'estado'         => 'activo',
            'registrado_por' => $this->faker->name(),
        ];
    }
}