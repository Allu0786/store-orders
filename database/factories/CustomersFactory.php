<?php

namespace Database\Factories;

use illuminate\Database\Eloquent\Factories\Factory;

class CustomersFactory extends Factory
{
   
    public function definition(): array
    {
        return [
           'name' => fake()->name(),
           'email' => fake()->unique()->safeEmail(),
        ];
    }
}

?>