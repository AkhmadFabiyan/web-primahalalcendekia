<?php

namespace App\Domain\Workflow\Actions;

use App\Enums\EntryStatus;
use App\Models\PlottingMaterial;
use App\Models\PlottingMenu;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class SaveProjectPlottingAction
{
    public function __construct(private readonly UpdateEntryProgressAction $updateEntryProgress) {}

    public function execute(Project $project, User $actor, array $materials, array $menus): void
    {
        DB::transaction(function () use ($project, $actor, $materials, $menus): void {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);
            $assignedRoles = ProjectAssignment::query()
                ->where('project_id', $lockedProject->id)
                ->where('user_id', $actor->id)
                ->whereIn('assignment_role', ['Entry', 'SPV Entry'])
                ->whereNull('ended_at')
                ->pluck('assignment_role');

            if ($assignedRoles->isEmpty() && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Hanya PIC Entry atau SPV Entry aktif yang dapat mengubah Plotting.');
            }

            $this->syncMaterials($lockedProject, $materials);
            $this->syncMenus($lockedProject, $menus);

            if ($assignedRoles->contains('Entry')) {
                $step = WorkflowStep::query()->where('project_id', $lockedProject->id)->where('track_code', 'ENTRY')->first();
                $current = $step ? EntryStatus::tryFrom($step->status) : null;
                if ($current && $current->getProgress() < EntryStatus::INPUTTING_MATERIALS_PRODUCTS->getProgress()) {
                    $this->updateEntryProgress->execute($lockedProject, $actor, EntryStatus::INPUTTING_MATERIALS_PRODUCTS, 'Plotting Bahan dan Menu diperbarui.');
                }
            }
        });
    }

    private function syncMaterials(Project $project, array $materials): void
    {
        $keptIds = [];
        foreach ($materials as $material) {
            $id = $material['id'] ?? null;
            $record = $id ? PlottingMaterial::query()->where('project_id', $project->id)->findOrFail($id) : new PlottingMaterial(['project_id' => $project->id]);
            $record->fill(collect($material)->only([
                'name_brand', 'material_type', 'producer', 'supplier',
                'halal_certificate_issuer', 'halal_certificate_number',
            ])->all())->save();
            $keptIds[] = $record->id;
        }
        PlottingMaterial::query()->where('project_id', $project->id)->when($keptIds, fn ($query) => $query->whereNotIn('id', $keptIds))->delete();
    }

    private function syncMenus(Project $project, array $menus): void
    {
        $keptIds = [];
        foreach ($menus as $menu) {
            $id = $menu['id'] ?? null;
            $record = $id ? PlottingMenu::query()->where('project_id', $project->id)->findOrFail($id) : new PlottingMenu(['project_id' => $project->id]);
            $record->menu = $menu['menu'];
            $record->save();
            $keptIds[] = $record->id;
        }
        PlottingMenu::query()->where('project_id', $project->id)->when($keptIds, fn ($query) => $query->whereNotIn('id', $keptIds))->delete();
    }
}
