<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('leads', 'client_id')) {
            Schema::table('leads', function (Blueprint $table): void {
                $table->foreignUuid('client_id')->nullable()->after('id')->constrained('clients')->nullOnDelete();
            });
        }
        if (! Schema::hasColumn('leads', 'reserved_client_id')) {
            Schema::table('leads', function (Blueprint $table): void {
                $table->string('reserved_client_id')->nullable()->unique()->after('client_id');
            });
        }

        if (! Schema::hasColumn('invoices', 'lead_id')) {
            Schema::table('invoices', function (Blueprint $table): void {
                $table->foreignUuid('lead_id')->nullable()->after('project_id')->constrained('leads')->nullOnDelete();
            });
        }
        if (! Schema::hasColumn('invoices', 'financial_direction')) {
            Schema::table('invoices', function (Blueprint $table): void {
                $table->string('financial_direction')->nullable()->after('invoice_type');
            });
        }
        if (! Schema::hasColumn('projects', 'project_number')) {
            Schema::table('projects', function (Blueprint $table): void {
                $table->string('project_number')->nullable()->after('id');
            });
        }

        DB::table('invoices')->where('audience', 'CLIENT')->update(['financial_direction' => 'RECEIVABLE']);
        DB::table('invoices')->whereIn('audience', ['PARTNER', 'LPH', 'GOVERNMENT'])->update(['financial_direction' => 'PAYABLE']);
        DB::table('invoices')->whereNull('financial_direction')->update(['financial_direction' => 'RECEIVABLE']);

        DB::table('clients')->orderBy('created_at')->each(function (object $client): void {
            preg_match('/(\d{4})$/', (string) $client->business_id, $matches);
            $clientSequence = $matches[1] ?? '0000';
            $projectSequence = 1;

            DB::table('projects')->where('client_id', $client->id)->orderBy('created_at')->each(
                function (object $project) use (&$projectSequence, $clientSequence): void {
                    if (blank($project->project_number ?? null)) {
                        $year = $project->created_at ? date('Y', strtotime($project->created_at)) : date('Y');
                        $number = sprintf('PRJ/PHC/%s/%s-%02d', $year, $clientSequence, $projectSequence);
                        DB::table('projects')->where('id', $project->id)->update([
                            'project_number' => $number,
                            'project_name' => $number.' — '.$project->service_type,
                        ]);
                    }
                    $projectSequence++;
                },
            );
        });

        $invoiceIndexes = collect(Schema::getIndexes('invoices'))->pluck('name')->all();
        $invoiceForeignKeys = collect(Schema::getForeignKeys('invoices'))->pluck('name')->all();

        Schema::table('invoices', function (Blueprint $table) use ($invoiceForeignKeys): void {
            if (in_array('invoices_project_id_foreign', $invoiceForeignKeys, true)) {
                $table->dropForeign('invoices_project_id_foreign');
            }
        });
        Schema::table('invoices', function (Blueprint $table) use ($invoiceIndexes): void {
            if (in_array('invoice_unique_sequence', $invoiceIndexes, true)) {
                $table->dropUnique('invoice_unique_sequence');
            }
        });

        Schema::table('invoices', function (Blueprint $table): void {
            $table->uuid('project_id')->nullable()->change();
            $table->string('financial_direction')->default('RECEIVABLE')->nullable(false)->change();
        });

        $invoiceIndexes = collect(Schema::getIndexes('invoices'))->pluck('name')->all();
        $invoiceForeignKeys = collect(Schema::getForeignKeys('invoices'))->pluck('name')->all();
        Schema::table('invoices', function (Blueprint $table) use ($invoiceIndexes, $invoiceForeignKeys): void {
            if (! in_array('invoices_project_id_foreign', $invoiceForeignKeys, true)) {
                $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            }
            if (! in_array('invoice_project_unique', $invoiceIndexes, true)) {
                $table->unique(['project_id', 'invoice_type', 'sequence', 'audience'], 'invoice_project_unique');
            }
            if (! in_array('invoice_lead_unique', $invoiceIndexes, true)) {
                $table->unique(['lead_id', 'invoice_type', 'sequence', 'audience'], 'invoice_lead_unique');
            }
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->string('project_number')->nullable(false)->change();
        });
        $projectIndexes = collect(Schema::getIndexes('projects'))->pluck('name')->all();
        if (! in_array('projects_project_number_unique', $projectIndexes, true)) {
            Schema::table('projects', fn (Blueprint $table) => $table->unique('project_number'));
        }
    }

    public function down(): void
    {
        // Kontrak ini telah menjadi baseline Project-centric dan tidak diturunkan secara destruktif.
    }
};
