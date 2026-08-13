<?php

namespace App\Domain\Documents\Actions;

use App\Domain\Workflow\Actions\HandoverProjectToEntryAction;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\SihalalCredential;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SaveSihalalCredentialAction
{
    public function __construct(
        private readonly HandoverProjectToEntryAction $handoverProjectToEntry,
    ) {}

    /**
     * @param  User  $actor  Admin Perusahaan saving the credential
     *
     * @throws \Exception
     */
    public function execute(Project $project, User $actor, string $email, string $password): SihalalCredential
    {
        if (! $actor->can('Manage:SihalalCredentials') && ! $actor->can('Override:Workflow')) {
            throw new \InvalidArgumentException('Anda tidak memiliki izin mengelola akun SIHALAL.');
        }

        if (! in_array($project->status, [ProjectStatus::ACTIVE, ProjectStatus::OPERATIONAL], true)) {
            throw new \InvalidArgumentException('Akun SIHALAL hanya dapat disimpan untuk Project aktif.');
        }
        if ($project->getDocumentModuleStatus() !== 'COMPLETE') {
            throw new \InvalidArgumentException('Seluruh dokumen wajib harus lengkap sebelum akun SIHALAL disimpan.');
        }

        $isAdminPic = ProjectAssignment::query()->where('project_id', $project->id)
            ->where('assignment_role', 'Admin Perusahaan')->where('user_id', $actor->id)
            ->whereNull('ended_at')->exists();
        if (! $isAdminPic && ! $actor->can('Override:Workflow')) {
            throw new \InvalidArgumentException('Hanya PIC Admin Perusahaan aktif yang dapat menyimpan akun SIHALAL.');
        }

        return DB::transaction(function () use ($project, $actor, $email, $password) {

            // 1. Save or Update Credential
            $credential = SihalalCredential::firstOrNew(['project_id' => $project->id]);

            if (! $credential->exists) {
                $credential->created_by = $actor->id;
            }

            $credential->email_encrypted = $email;
            $credential->password_encrypted = $password;
            $credential->updated_by = $actor->id;
            $credential->save();

            activity('sihalal-credential')
                ->performedOn($credential)
                ->causedBy($actor)
                ->withProperties([
                    'attributes' => ['status' => 'CREDENTIAL_SAVED'],
                    'context' => [
                        'division' => 'Admin Perusahaan',
                        'note' => 'Kredensial SIHALAL disimpan atau diperbarui.',
                    ],
                ])
                ->event($credential->wasRecentlyCreated ? 'created' : 'updated')
                ->log('Kredensial SIHALAL disimpan');

            $this->handoverProjectToEntry->execute($project, $actor);

            return $credential;
        });
    }
}
