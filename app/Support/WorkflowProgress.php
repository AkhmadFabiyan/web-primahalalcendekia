<?php

namespace App\Support;

use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Models\Project;

final class WorkflowProgress
{
    public const WEIGHTS = [
        'ENTRY' => 30,
        'COMPANION' => 30,
        'AUDITOR' => 40,
    ];

    /** @return array{ENTRY: int, COMPANION: int, AUDITOR: int, total: float} */
    public static function forProject(Project $project): array
    {
        $steps = $project->relationLoaded('workflowSteps')
            ? $project->workflowSteps
            : $project->workflowSteps()->get();

        $progress = collect(array_keys(self::WEIGHTS))
            ->mapWithKeys(fn (string $track): array => [
                $track => self::forStatus($track, $steps->firstWhere('track_code', $track)?->status),
            ]);

        $total = collect(self::WEIGHTS)->sum(
            fn (int $weight, string $track): float => $progress[$track] * ($weight / 100),
        );

        return [
            'ENTRY' => $progress['ENTRY'],
            'COMPANION' => $progress['COMPANION'],
            'AUDITOR' => $progress['AUDITOR'],
            'total' => round($total, 1),
        ];
    }

    public static function forStatus(string $track, ?string $status): int
    {
        if ($status === null) {
            return 0;
        }

        return match ($track) {
            'ENTRY' => EntryStatus::tryFrom($status)?->getProgress() ?? 0,
            'COMPANION' => CompanionStatus::tryFrom($status)?->getProgress() ?? 0,
            'AUDITOR' => AuditorStatus::tryFrom($status)?->getProgress() ?? 0,
            default => 0,
        };
    }

    public static function format(int|float $progress): string
    {
        $formatted = rtrim(rtrim(number_format($progress, 1, ',', '.'), '0'), ',');

        return $formatted.'%';
    }
}
