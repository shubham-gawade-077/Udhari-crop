<?php

namespace App\Providers;

use App\Models\Agency;
use App\Models\ContactUs;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Education;
use App\Models\Experience;
use App\Models\FollowUp;
use App\Models\FollowupHistory;
use App\Models\FollowupStatus;
use App\Models\FollowupType;
use App\Models\Industry;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\PaymentFollowup;
use App\Models\StaffProfile;
use App\Models\Subcustomer;
use App\Services\LeadService;
use App\Services\InvoiceService;
use App\Services\CustomerService;
use App\Observers\ActivityObserver;
use App\Observers\FollowUpObserver;
use App\Services\LeadSourceService;
use Illuminate\Support\Facades\Gate;
use App\Services\FollowUpTypeService;
use Illuminate\Support\ServiceProvider;
use App\Repositories\DashboardRepository;
use App\Repositories\Eloquent\LeadRepository;
use App\Repositories\Eloquent\LeadSourceRepository;
use App\Services\Contracts\InvoiceServiceInterface;
use App\Services\Contracts\CustomerServiceInterface;
use App\Services\Contracts\LeadSourceServiceInterface;
use App\Repositories\Contracts\LeadRepositoryInterface;
use App\Repositories\Contracts\DashboardRepositoryInterface;
use App\Repositories\Contracts\LeadSourceRepositoryInterface;
use Dom\Document;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Contracts\StaffProfileRepositoryInterface::class, \App\Repositories\Eloquent\StaffProfileRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ExperienceRepositoryInterface::class, \App\Repositories\Eloquent\ExperienceRepository::class);
        $this->app->bind(\App\Repositories\Contracts\EducationRepositoryInterface::class, \App\Repositories\Eloquent\EducationRepository::class);
        $this->app->bind(\App\Repositories\Contracts\DocumentRepositoryInterface::class, \App\Repositories\Eloquent\DocumentRepository::class);
        $this->app->bind(DashboardRepositoryInterface::class, DashboardRepository::class);
        $this->app->bind(\App\Services\Contracts\StaffServiceInterface::class, \App\Services\StaffService::class);
        $this->app->bind(\App\Repositories\Contracts\UserRepositoryInterface::class, \App\Repositories\Eloquent\UserRepository::class);
        $this->app->bind(\App\Services\Contracts\RoleServiceInterface::class, \App\Services\RoleService::class);
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);
        $this->app->bind(LeadSourceServiceInterface::class, LeadSourceService::class);
        $this->app->bind(LeadSourceRepositoryInterface::class, LeadSourceRepository::class);
        $this->app->bind(\App\Repositories\Contracts\FollowUpTypeRepositoryInterface::class, \App\Repositories\Eloquent\FollowUpTypeRepository::class);
        $this->app->bind(\App\Services\Contracts\FollowUpTypeServiceInterface::class, FollowUpTypeService::class);
        $this->app->bind(\App\Services\Contracts\FollowUpStatusServiceInterface::class, \App\Services\FollowUpStatusService::class);
        $this->app->bind(\App\Repositories\Contracts\FollowUpStatusRepositoryInterface::class, \App\Repositories\Eloquent\FollowUpStatusRepository::class);
        $this->app->bind(LeadRepositoryInterface::class, LeadRepository::class);
        $this->app->bind(\App\Services\Contracts\LeadServiceInterface::class, \App\Services\LeadService::class);
        $this->app->bind(\App\Repositories\Contracts\FollowUpRepositoryInterface::class, \App\Repositories\Eloquent\FollowUpRepository::class);
        $this->app->bind(\App\Repositories\Contracts\FollowUpHistoryRepositoryInterface::class, \App\Repositories\Eloquent\FollowUpHistoryRepository::class);
        $this->app->bind(\App\Services\Contracts\FollowUpServiceInterface::class, \App\Services\FollowUpService::class);
        $this->app->bind(\App\Repositories\Contracts\IndustryRepositoryInterface::class, \App\Repositories\Eloquent\IndustryRepository::class);
        $this->app->bind(\App\Repositories\Contracts\CustomerRepositoryInterface::class, \App\Repositories\Eloquent\CustomerRepository::class);
        $this->app->bind(\App\Services\Contracts\SubCustomerServiceInterface::class, \App\Services\SubCustomerService::class);
        $this->app->bind(\App\Repositories\Contracts\SubCustomerRepositoryInterface::class, \App\Repositories\Eloquent\SubCustomerRepository::class);
        $this->app->bind(\App\Repositories\Contracts\AgencyRepositoryInterface::class, \App\Repositories\Eloquent\AgencyRepository::class);
        $this->app->bind(\App\Services\Contracts\AgencyServiceInterface::class, \App\Services\AgencyService::class);
        $this->app->bind(\App\Services\Contracts\InvoiceServiceInterface::class, \App\Services\InvoiceService::class);
        $this->app->bind(\App\Repositories\Contracts\InvoiceRepositoryInterface::class, \App\Repositories\Eloquent\InvoiceRepository::class);
         $this->app->bind(\App\Repositories\Contracts\ActivityLogRepositoryInterface::class, \App\Repositories\Eloquent\ActivityLogRepository::class);
          $this->app->bind(\App\Services\Contracts\ActivityLogServiceInterface::class,\App\Services\ActivityLogService::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        FollowUp::observe(FollowUpObserver::class);
          User::observe(ActivityObserver::class);
    Invoice::observe(ActivityObserver::class);
    Customer::observe(ActivityObserver::class);
    Subcustomer::observe(ActivityObserver::class);
    Agency::observe(ActivityObserver::class);
    ContactUs::observe(ActivityObserver::class);
    Education::observe(ActivityObserver::class);
    Experience::observe(ActivityObserver::class);
    FollowUp::observe(ActivityObserver::class);
    FollowupHistory::observe(ActivityObserver::class);
    FollowupStatus::observe(ActivityObserver::class);
    FollowupType::observe(ActivityObserver::class);
    Industry::observe(ActivityObserver::class);
    Lead::observe(ActivityObserver::class);
    LeadSource::observe(ActivityObserver::class);
    PaymentFollowup::observe(ActivityObserver::class);
    StaffProfile::observe(ActivityObserver::class);
    }
}
