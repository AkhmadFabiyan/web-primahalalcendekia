<?php

namespace App\Livewire;

use App\Enums\LeadStatus;
use App\Livewire\Schemas\PublicLeadFormSchema;
use App\Models\Lead;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Livewire\Component;
use Livewire\WithFileUploads;

class PublicLeadForm extends Component implements HasForms
{
    use InteractsWithForms, WithFileUploads;

    public ?Lead $lead = null;

    public ?array $data = [];

    public function getRenderHookScopes(): array
    {
        return [];
    }

    public function mount($token): void
    {
        $this->lead = Lead::query()->where('form_token', $token)->firstOrFail();

        if ($this->lead->status !== LeadStatus::DRAFT) {
            abort(403, 'Formulir ini sudah tidak aktif.');
        }

        if ($this->lead->form_status === 'SUBMITTED') {
            abort(403, 'Formulir ini sudah diisi.');
        }

        $this->form->fill([
            'pengajuan' => filled($this->lead->foundation_name) ? 'SPPG/Dapur MBG' : 'Reguler',
            'company_name' => $this->lead->company_name,
            'owner_name' => $this->lead->owner_name,
            'owner_phone' => $this->lead->owner_phone,
            'address' => $this->lead->address,
            'city' => $this->lead->city,
            'province' => $this->lead->province,
            'postal_code' => $this->lead->postal_code,
            'foundation_name' => $this->lead->foundation_name,
            'pic_name' => $this->lead->pic_name,
            'pic_phone' => $this->lead->pic_phone,
            'slhs_status' => $this->lead->slhs_status,
            'penyelia_email' => $this->lead->penyelia_email,
            'penyelia_name' => $this->lead->penyelia_name,
            'penyelia_phone' => $this->lead->penyelia_phone,
            'penyelia_education' => $this->lead->penyelia_education,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->model($this->lead)
            ->components(PublicLeadFormSchema::components());
    }

    public function submit(): void
    {
        $this->lead->refresh();

        if ($this->lead->status !== LeadStatus::DRAFT) {
            abort(403, 'Formulir ini sudah tidak aktif.');
        }

        $data = $this->form->getState();
        $updateData = ['form_status' => 'SUBMITTED'];
        $fields = [
            'company_name', 'owner_name', 'owner_phone', 'address', 'city', 'province', 'postal_code', 'foundation_name',
            'pic_name', 'pic_phone', 'slhs_status', 'penyelia_email', 'penyelia_name',
            'penyelia_phone', 'penyelia_education',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = $data[$field];
            }
        }

        $this->lead->update($updateData);
        $this->form->model($this->lead)->saveRelationships();

        session()->flash('message', 'Pendaftaran Anda berhasil disubmit. Tim kami akan segera menghubungi Anda.');
    }

    public function render()
    {
        return view('livewire.public-lead-form')->layout('layouts.app');
    }
}
