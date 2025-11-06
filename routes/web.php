<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ActivityLog\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/sendContactMail', [WebsiteController::class, 'sendContactMail'])->name('sendContactMail');

// Public routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout (protected)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes

// Only Super Admin can access all protected routes
Route::middleware(['auth', 'role:Super Admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class,'getDashboardData'])->name('dashboard.data');

    // Staff Management
    Route::prefix('staff')->name('staff.')->namespace('App\Http\Controllers\Staff')->group(function () {
        Route::get('datatable', 'StaffController@datatable')->name('datatable')->middleware('permission:staff.view');
        Route::get('/', 'StaffController@index')->name('index')->middleware('permission:staff.view');
        Route::get('create', 'StaffController@create')->name('create')->middleware('permission:staff.create');
        Route::post('/', 'StaffController@store')->name('store')->middleware('permission:staff.create');
        Route::get('{staff}', 'StaffController@show')->name('show')->middleware('permission:staff.view');
        Route::get('{staff}/edit', 'StaffController@edit')->name('edit')->middleware('permission:staff.edit');
        Route::put('{staff}', 'StaffController@update')->name('update')->middleware('permission:staff.edit');
        Route::delete('{staff}', 'StaffController@destroy')->name('destroy')->middleware('permission:staff.delete');
    });

    // Role Management
    Route::prefix('role')->name('role.')->namespace('App\Http\Controllers\Role')->group(function () {
        Route::get('create', 'RoleController@create')->name('create')->middleware('permission:role.create');
        Route::post('/', 'RoleController@store')->name('store')->middleware('permission:role.create');
        Route::get('/', 'RoleController@index')->name('index')->middleware('permission:role.view');
        Route::get('{role}/edit', 'RoleController@edit')->name('edit')->middleware('permission:role.edit');
        Route::put('{role}', 'RoleController@update')->name('update')->middleware('permission:role.edit');
        Route::delete('{role}', 'RoleController@destroy')->name('destroy')->middleware('permission:role.delete');
    });

    // Customer Management
    Route::prefix('client')->name('customer.')->namespace('App\Http\Controllers\Customer')->group(function () {
        Route::get('create', 'CustomerController@create')->name('create')->middleware('permission:customer.create');
        Route::post('/', 'CustomerController@store')->name('store')->middleware('permission:customer.create');
        Route::get('/', 'CustomerController@index')->name('index')->middleware('permission:customer.view');
        Route::get('{customer}/edit', 'CustomerController@edit')->name('edit')->middleware('permission:customer.edit');
        Route::put('{customer}', 'CustomerController@update')->name('update')->middleware('permission:customer.edit');
        Route::delete('{customer}', 'CustomerController@destroy')->name('destroy')->middleware('permission:customer.delete');
        Route::get('datatable', 'CustomerController@datatable')->name('datatable')->middleware('permission:customer.view');
        Route::get('{customer}', 'CustomerController@show')->name('show')->middleware('permission:customer.view');
    });

    Route::prefix('customer')->name('subcustomer.')->namespace('App\Http\Controllers\SubCustomer')->group(function () {
            // ✅ Import Export routes
    Route::get('export', 'SubCustomerController@export')->name('export');
    Route::post('import', 'SubCustomerController@import')->name('import');
    
        Route::get('/', 'SubCustomerController@index')->name('index');
        Route::get('datatable', 'SubCustomerController@datatable')->name('datatable');
        Route::get('create', 'SubCustomerController@create')->name('create');
        Route::post('/', 'SubCustomerController@store')->name('store');
        Route::get('{customer}/edit', 'SubCustomerController@edit')->name('edit');
        Route::put('{customer}', 'SubCustomerController@update')->name('update');
        Route::delete('{customer}', 'SubCustomerController@destroy')->name('destroy');
        Route::get('{customer}', 'SubCustomerController@show')->name('show');
       
    });

    Route::prefix('lead-source')->name('lead-source.')->namespace('App\Http\Controllers\LeadFollowup')->group(function () {
        Route::get('/', 'LeadSourceController@index')->name('index');
        Route::post('/', 'LeadSourceController@store')->name('store');
        Route::get('datatable', 'LeadSourceController@datatable')->name('datatable');
        Route::get('{leadSource}/edit', 'LeadSourceController@edit')->name('edit');
        Route::put('{leadSource}', 'LeadSourceController@update')->name('update');
        Route::delete('{leadSource}', 'LeadSourceController@destroy')->name('destroy');
    });

    // Follow Type Management
    Route::prefix('follow-type')->name('follow-type.')->namespace('App\Http\Controllers\LeadFollowup')->group(function () {
        Route::get('/', 'FollowUpTypeController@index')->name('index');
        Route::post('/', 'FollowUpTypeController@store')->name('store');
        Route::get('datatable', 'FollowUpTypeController@datatable')->name('datatable');
        Route::get('{followType}/edit', 'FollowUpTypeController@edit')->name('edit');
        Route::put('{followType}', 'FollowUpTypeController@update')->name('update');
        Route::delete('{followType}', 'FollowUpTypeController@destroy')->name('destroy');
    });

    // Follow Status Management
    Route::prefix('follow-status')->name('follow-status.')->namespace('App\Http\Controllers\LeadFollowup')->group(function () {
        Route::get('/', 'FollowUpStatusController@index')->name('index');
        Route::post('/', 'FollowUpStatusController@store')->name('store');
        Route::get('datatable', 'FollowUpStatusController@datatable')->name('datatable');
        Route::get('{followStatus}/edit', 'FollowUpStatusController@edit')->name('edit');
        Route::put('{followStatus}', 'FollowUpStatusController@update')->name('update');
        Route::delete('{followStatus}', 'FollowUpStatusController@destroy')->name('destroy');
    });

    // Industry Management
    Route::prefix('industry')->name('industry.')->namespace('App\Http\Controllers\Industry')->group(function () {
        Route::get('/', 'IndustryController@index')->name('index');
        Route::post('/', 'IndustryController@store')->name('store');
        Route::get('datatable', 'IndustryController@datatable')->name('datatable');
        Route::get('subindustry/{industry}', 'IndustryController@subindustry')->name('subindustry');
        Route::get('{industry}/edit', 'IndustryController@edit')->name('edit');
        Route::put('{industry}', 'IndustryController@update')->name('update');
        Route::delete('{industry}', 'IndustryController@destroy')->name('destroy');
    });

    Route::prefix('agency')->name('agency.')->namespace('App\Http\Controllers\Agency')->group(function () {
        Route::get('/', 'AgencyController@index')->name('index');
        Route::post('/', 'AgencyController@store')->name('store');
        Route::get('datatable', 'AgencyController@datatable')->name('datatable');
        Route::get('get-agencies-by-customer/{customerId}', 'AgencyController@getAgenciesByCustomer')->name('get-agencies-by-customer');
        Route::get('{agency}/edit', 'AgencyController@edit')->name('edit');
        Route::put('{agency}', 'AgencyController@update')->name('update');
        Route::delete('{agency}', 'AgencyController@destroy')->name('destroy');
    });

    // Follow Status Management
    Route::prefix('lead')->name('lead.')->namespace('App\Http\Controllers\LeadFollowup')->group(function () {
        Route::get('/', 'LeadManagementController@index')->name('index');
        Route::get('datatable', 'LeadManagementController@datatable')->name('datatable');
        Route::get('create', 'LeadManagementController@create')->name('create');
        Route::post('/', 'LeadManagementController@store')->name('store');
        Route::get('{lead}/edit', 'LeadManagementController@edit')->name('edit');
        Route::put('{lead}', 'LeadManagementController@update')->name('update');
        Route::delete('{lead}', 'LeadManagementController@destroy')->name('destroy');
        Route::get('search', 'LeadManagementController@search')->name('search');
    });

    Route::prefix('followup')->name('followup.')->namespace('App\Http\Controllers\LeadFollowup')->group(function () {
        Route::get('/', 'FollowUpController@index')->name('index');
        Route::get('datatable', 'FollowUpController@datatable')->name('datatable');
        Route::put('{followUp}', 'FollowUpController@update')->name('update');
        Route::get('{followUp}', 'FollowUpController@show')->name('show');
        Route::post('/', 'FollowUpController@store')->name('store');
    });

     Route::prefix('Invoice')->name('Invoice.')->namespace('App\Http\Controllers\Invoice')->group(function () {
        Route::get('/', 'InvoiceController@index')->name('index');
        Route::get('datatable', 'InvoiceController@datatable')->name('datatable');
        Route::get('create', 'InvoiceController@create')->name('create');
        Route::post('/', 'InvoiceController@store')->name('store');
        Route::get('{invoice}/edit', 'InvoiceController@edit')->name('edit');
        Route::put('{invoice}', 'InvoiceController@update')->name('update');
        Route::delete('{invoice}', 'InvoiceController@destroy')->name('destroy');
        Route::get('{invoice}', 'InvoiceController@show')->name('show');
        
          Route::get('export', 'InvoiceController@export')->name('export');
            Route::post('import', 'InvoiceController@import')->name('import');
    });
     Route::prefix('ActivityLog')->name('ActivityLog.')->namespace('App\Http\Controllers\ActivityLog')->group(function () {
         Route::get('/', 'ActivityLogController@index')->name('index');
            Route::get('datatable', 'ActivityLogController@datatable')->name('datatable');

    });

   
});