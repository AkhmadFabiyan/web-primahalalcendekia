<?php

use App\Http\Controllers\InvoicePrintController;
use App\Http\Controllers\NavigationBadgeController;
use App\Http\Controllers\SitemapController;
use App\Livewire\PublicLeadForm;
use App\Models\Certificate;
use App\Services\LandingPageContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function (LandingPageContentService $landingPageContent) {
    return view('landing-new.welcome', [
        'landingContent' => $landingPageContent->get(),
    ]);
})->name('public.home');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('public.sitemap');

Route::get('/klien', function (LandingPageContentService $landingPageContent) {
    $certificates = Cache::remember('public_certificates', 3600, function () {
        return Certificate::with('project.client')->get()->map(function ($cert) {
            return [
                'id' => $cert->id,
                'noHalal' => $cert->certificate_number,
                'nama' => $cert->project->client->company_name ?? '-',
                'bidang' => $cert->project->client->business_sector ?? ($cert->project->service_type ? $cert->project->service_type->getLabel() : '-'),
            ];
        });
    });

    return view('landing.klien', [
        'certificates' => $certificates,
        'landingContent' => $landingPageContent->get(),
    ]);
})->name('public.klien');

Route::get('/form-pendaftaran/{token}', PublicLeadForm::class)->name('public.lead.form');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/navigation-badges', NavigationBadgeController::class)
        ->name('navigation-badges.snapshot');
    Route::get('/finance/invoices/{invoice}/print', InvoicePrintController::class)->name('invoice.print');
    Route::redirect('/reports', '/dashboard/reports');

    Route::redirect('/dashboard/lph-invoice', '/dashboard/document-sihalal');
    Route::redirect('/dashboard/certificates', '/dashboard/document-sihalal');

    Route::redirect('/workspace/document-sihalal', '/dashboard/document-sihalal');
    Route::redirect('/workspace/plotting', '/dashboard/plotting');
    Route::redirect('/workspace/audit-scheduling', '/dashboard/audit-scheduling');
    Route::redirect('/workspace/audit-findings', '/dashboard/audit-findings');
    Route::redirect('/workspace/lph-invoice', '/dashboard/document-sihalal');
    Route::redirect('/workspace/government-invoice', '/dashboard/document-sihalal');
    Route::redirect('/workspace/certificate-upload', '/dashboard/document-sihalal');
});

Route::fallback(function () {
    return new RedirectResponse(url('/'));
});
