<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'         => $this->faker->word(),
            'precio_venta'   => $this->faker->randomFloat(2, 600, 1000),
            'descripcion'    => $this->faker->sentence(),
            'stock'          => $this->faker->numberBetween(1, 100),
            'stock_minimo'   => $this->faker->numberBetween(1, 10),
            'imagen'         => null,
            'estado'         => 'activo',
            'registrado_por' => $this->faker->name(),
        ];
    }
}