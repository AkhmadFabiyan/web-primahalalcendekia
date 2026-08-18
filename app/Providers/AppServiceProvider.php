<?php

namespace App\Providers;

use App\Domain\Notifications\Listeners\NotificationEventSubscriber;
use App\Domain\Projects\Listeners\ActivateProjectOnPaymentVerified;
use App\Events\PaymentVerified;
use App\Listeners\LogSuccessfulLogin;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Certificate;
use App\Models\Client;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\WorkflowStep;
use App\Observers\LeadObserver;
use App\Observers\NavigationBadgeObserver;
use App\Support\ClientMediaPathGenerator;
use App\Support\DateFormat;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        config()->set('media-library.path_generator', ClientMediaPathGenerator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Table::configureUsing(fn (Table $table): Table => $table
            ->defaultDateDisplayFormat(DateFormat::DATE)
            ->defaultDateTimeDisplayFormat(DateFormat::DATE_TIME));

        Schema::configureUsing(fn (Schema $schema): Schema => $schema
            ->defaultDateDisplayFormat(DateFormat::DATE)
            ->defaultDateTimeDisplayFormat(DateFormat::DATE_TIME));

        DatePicker::configureUsing(fn (DatePicker $picker): DatePicker => $picker
            ->native(false)
            ->displayFormat(DateFormat::DATE));

        DateTimePicker::configureUsing(fn (DateTimePicker $picker): DateTimePicker => $picker
            ->native(false)
            ->displayFormat(DateFormat::DATE_TIME));

        Lead::observe(LeadObserver::class);
        Lead::observe(NavigationBadgeObserver::class);
        Invoice::observe(NavigationBadgeObserver::class);
        Project::observe(NavigationBadgeObserver::class);
        ProjectAssignment::observe(NavigationBadgeObserver::class);
        Task::observe(NavigationBadgeObserver::class);
        WorkflowStep::observe(NavigationBadgeObserver::class);
        AuditSchedule::observe(NavigationBadgeObserver::class);
        AuditFinding::observe(NavigationBadgeObserver::class);
        Payment::observe(NavigationBadgeObserver::class);
        Document::observe(NavigationBadgeObserver::class);
        Certificate::observe(NavigationBadgeObserver::class);
        Client::observe(NavigationBadgeObserver::class);

        Event::listen(
            PaymentVerified::class,
            ActivateProjectOnPaymentVerified::class
        );

        Event::listen(
            Login::class,
            LogSuccessfulLogin::class
        );

        Event::subscribe(NotificationEventSubscriber::class);
    }
}
