<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\ClienteTipo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $tipo = ClienteTipo::get()->random()->id;
        $name = $this->faker->name();

        $limite_de_credito = $this->faker->randomFloat(2, 1000, 20000);

        if ($limite_de_credito < 5000) {
            $limite_de_credito = 0;
        }

        if($limite_de_credito == 0){
            $dias_credito = 0;
            $facturas_permitidas = 0;
        }else{
            $dias_credito = $this->faker->numberBetween(7, 30);
            $facturas_permitidas =  intval($limite_de_credito / 1000);
        }

        return [
            'cliente_tipo_id' => $tipo,
            'name' => $name,
            'email' => $this->faker->unique()->safeEmail(),
            'nit' => $this->faker->unique()->numberBetween(100000000, 999999999),
            'dpi' => $this->faker->unique()->numberBetween(1000000000000, 9999999999999),
            'nombre_a_facturar' => $name,
            'limite_credito' => $limite_de_credito,
            'dias_credito' => $dias_credito,
            'facturas_permitidas' => $facturas_permitidas
        ];
    }
}
