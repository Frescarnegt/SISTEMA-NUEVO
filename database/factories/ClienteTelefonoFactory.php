<?php

namespace Database\Factories;


use App\Models\ClienteTelefono;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class ClienteTelefonoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        
        return [
            'cliente_id' => 1,
            'numero' => $this->faker->randomNumber(8),
            'principal'  => 0,
        ];
    }
}
