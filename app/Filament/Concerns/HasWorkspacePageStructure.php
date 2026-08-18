<?php

namespace App\Filament\Concerns;

use App\Filament\Widgets\WorkspaceSummaryWidget;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Contracts\Support\Htmlable;

trait HasWorkspacePageStructure
{
    abstract protected function workspaceDescription(): string;

    abstract protected function workspaceSummaryType(): string;

    public function getSubheading(): string|Htmlable|null
    {
        return $this->workspaceDescription();
    }

    /** @return array<class-string<WorkspaceSummaryWidget>|WidgetConfiguration> */
    protected function getHeaderWidgets(): array
    {
        return [
            WorkspaceSummaryWidget::make([
                'resourceClass' => static::$resource,
                'summaryType' => $this->workspaceSummaryType(),
            ]),
        ];
    }

    /** @return array<string, int> */
    public function getHeaderWidgetsColumns(): array
    {
        return [
            'default' => 1,
        ];
    }
}
