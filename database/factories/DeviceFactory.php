<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true) . ' device',
            'phone_number' => '628' . $this->faker->numerify('##########'),
            'status' => $this->faker->randomElement(['disconnected', 'connecting', 'connected']),
            'session_path' => null,
        ];
    }
}
