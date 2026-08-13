<?php

namespace Database\Factories;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Client> */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'business_id' => 'PHC-HAL-'.now()->year.'-'.fake()->unique()->numerify('####'),
            'client_type' => ClientType::DIRECT,
            'company_name' => fake()->company(),
            'company_type' => 'PT',
            'business_sector' => fake()->word(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'province' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'pic_name' => fake()->name(),
            'pic_phone' => fake()->phoneNumber(),
            'pic_email' => fake()->unique()->safeEmail(),
        ];
    }
}
