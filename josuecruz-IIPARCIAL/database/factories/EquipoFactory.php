<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    protected $model = Equipo::class;

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('EQ-####-???'),
            'nombre' => fake()->randomElement([
                'Laptop Pro',
                'Monitor LED 24"',
                'Teclado Mecánico',
                'Mouse Inalámbrico',
                'Impresora Láser',
                'Router Empresarial',
                'Switch 24 Puertos',
                'PC de Escritorio',
                'Proyector HD',
                'Servidor Rack'
            ]) . ' ' . fake()->numerify('##'),
            'marca' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Cisco', 'Epson', 'Logitech']),
            'fecha_adquisicion' => fake()->dateTimeBetween('-5 years', 'today')->format('Y-m-d'),
            'estado' => fake()->randomElement(['disponible', 'asignado', 'mantenimiento']),
        ];
    }
}