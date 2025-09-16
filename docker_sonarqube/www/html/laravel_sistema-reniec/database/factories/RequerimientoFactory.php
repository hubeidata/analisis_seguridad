<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RequerimientoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [

            'id_origen_tipo' => $this->faker->numerify(1),
            'id_dep' => $this->faker->numerify(1),
            'id_prov' => $this->faker->numerify(1),
            'id_dist' => $this->faker->numerify(1),
            'ref_doc_fecha' => $this->faker->dateTime(),
            'ref_doc_nro' => $this->faker->numerify(1),
            'observaciones' => $this->faker->text(),
            'created_by' => $this->faker->numerify(8),
            'updated_by' => $this->faker->numerify(8),
            'deleted_by' => $this->faker->numerify(8),
            'created_at' => now(),

        ];
    }
}
