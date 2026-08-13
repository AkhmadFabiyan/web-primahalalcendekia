<?php

namespace Database\Factories;

use App\Enums\PackageType;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $projectNumber = 'PRJ/PHC/'.now()->format('Y').'/'.fake()->unique()->numerify('####-##');

        return [
            'client_id' => Client::factory(),
            'project_number' => $projectNumber,
            'project_name' => $projectNumber.' — HALAL',
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 1_000_000,
            'partner_nominal' => null,
            'payment_scheme' => 'SINGLE_PAYMENT',
            'installment_count' => 1,
            'status' => ProjectStatus::WAITING_ACTIVATION,
        ];
    }
}
