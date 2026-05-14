<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'         => $this->faker->name(),
            'direccion'      => $this->faker->address(),
            'documento'      => $this->faker->unique()->numerify('##########'),
            'telefono'       => $this->faker->phoneNumber(),
            'correo'         => $this->faker->unique()->safeEmail(),
            'estado'         => 'activo',
            'registrado_por' => $this->faker->name(),
        ];
    }
}