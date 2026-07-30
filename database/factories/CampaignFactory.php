<?php

namespace Database\Factories;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->catchPhrase(),
            'message_template' => 'Halo {name}, promo spesial buat kamu hari ini!',
            'status' => 'draft',
            'delay_seconds' => $this->faker->numberBetween(3, 10),
        ];
    }
}
