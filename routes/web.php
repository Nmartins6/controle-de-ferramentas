<?php

use App\Http\Controllers\Admin\AdministrativeUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\EmployeeToolListController;
use App\Http\Controllers\EmployeeToolListPdfController;
use App\Http\Controllers\MaintenanceTeamController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StandardToolKitController;
use App\Http\Controllers\ToolCategoryController;
use App\Http\Controllers\ToolDeliveryController;
use App\Http\Controllers\ToolIncidentController;
use App\Http\Controllers\ToolRequestController;
use App\Http\Controllers\ToolTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::patch('/users/{user}/deactivate', [AdministrativeUserController::class, 'deactivate'])
            ->name('users.deactivate');
        Route::patch('/users/{user}/reset-password', [AdministrativeUserController::class, 'resetPassword'])
            ->name('users.reset-password');
        Route::resource('users', AdministrativeUserController::class)
            ->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::patch('/positions/{position}/deactivate', [PositionController::class, 'deactivate'])
        ->name('positions.deactivate');
    Route::resource('positions', PositionController::class)->except(['show', 'destroy']);

    Route::patch('/maintenance-teams/{maintenanceTeam}/deactivate', [MaintenanceTeamController::class, 'deactivate'])
        ->name('maintenance-teams.deactivate');
    Route::resource('maintenance-teams', MaintenanceTeamController::class)
        ->parameters(['maintenance-teams' => 'maintenanceTeam'])
        ->except(['destroy']);

    Route::patch('/employees/{employee}/deactivate', [EmployeeProfileController::class, 'deactivate'])
        ->name('employees.deactivate');
    Route::resource('employees', EmployeeProfileController::class)
        ->parameters(['employees' => 'employee'])
        ->except(['destroy']);

    Route::patch('/tool-requests/{toolRequest}/approve', [ToolRequestController::class, 'approve'])
        ->name('tool-requests.approve');
    Route::patch('/tool-requests/{toolRequest}/reject', [ToolRequestController::class, 'reject'])
        ->name('tool-requests.reject');
    Route::patch('/tool-requests/{toolRequest}/cancel', [ToolRequestController::class, 'cancel'])
        ->name('tool-requests.cancel');
    Route::resource('tool-requests', ToolRequestController::class)
        ->parameters(['tool-requests' => 'toolRequest'])
        ->only(['index', 'create', 'store', 'show']);

    Route::patch('/tool-deliveries/{toolDelivery}/confirm', [ToolDeliveryController::class, 'confirm'])
        ->name('tool-deliveries.confirm');
    Route::patch('/tool-deliveries/{toolDelivery}/refuse', [ToolDeliveryController::class, 'refuse'])
        ->name('tool-deliveries.refuse');
    Route::patch('/tool-deliveries/{toolDelivery}/cancel', [ToolDeliveryController::class, 'cancel'])
        ->name('tool-deliveries.cancel');
    Route::resource('tool-deliveries', ToolDeliveryController::class)
        ->parameters(['tool-deliveries' => 'toolDelivery'])
        ->only(['index', 'create', 'store', 'show']);

    Route::patch('/tool-incidents/{toolIncident}/mark-in-review', [ToolIncidentController::class, 'markInReview'])
        ->name('tool-incidents.mark-in-review');
    Route::patch('/tool-incidents/{toolIncident}/resolve', [ToolIncidentController::class, 'resolve'])
        ->name('tool-incidents.resolve');
    Route::patch('/tool-incidents/{toolIncident}/cancel', [ToolIncidentController::class, 'cancel'])
        ->name('tool-incidents.cancel');
    Route::resource('tool-incidents', ToolIncidentController::class)
        ->parameters(['tool-incidents' => 'toolIncident'])
        ->only(['index', 'create', 'store', 'show']);

    Route::patch('/employee-tool-lists/{employeeToolList}/mark-updated', [EmployeeToolListController::class, 'markUpdated'])
        ->name('employee-tool-lists.mark-updated');
    Route::patch('/employee-tool-lists/{employeeToolList}/mark-outdated', [EmployeeToolListController::class, 'markOutdated'])
        ->name('employee-tool-lists.mark-outdated');
    Route::get('/employee-tool-lists/{employeeToolList}/pdf', EmployeeToolListPdfController::class)
        ->name('employee-tool-lists.pdf');
    Route::post('/employee-tool-lists/apply-standard', [EmployeeToolListController::class, 'applyStandard'])
        ->name('employee-tool-lists.apply-standard');
    Route::post('/employee-tool-lists/{employeeToolList}/items', [EmployeeToolListController::class, 'storeItem'])
        ->name('employee-tool-lists.items.store');
    Route::patch('/employee-tool-lists/{employeeToolList}/items/{item}', [EmployeeToolListController::class, 'updateItem'])
        ->name('employee-tool-lists.items.update');
    Route::delete('/employee-tool-lists/{employeeToolList}/items/{item}', [EmployeeToolListController::class, 'destroyItem'])
        ->name('employee-tool-lists.items.destroy');
    Route::resource('employee-tool-lists', EmployeeToolListController::class)
        ->parameters(['employee-tool-lists' => 'employeeToolList'])
        ->except(['destroy']);

    Route::patch('/standard-tool-kits/{standardToolKit}/deactivate', [StandardToolKitController::class, 'deactivate'])
        ->name('standard-tool-kits.deactivate');
    Route::post('/standard-tool-kits/{standardToolKit}/items', [StandardToolKitController::class, 'storeItem'])
        ->name('standard-tool-kits.items.store');
    Route::patch('/standard-tool-kits/{standardToolKit}/items/{item}', [StandardToolKitController::class, 'updateItem'])
        ->name('standard-tool-kits.items.update');
    Route::delete('/standard-tool-kits/{standardToolKit}/items/{item}', [StandardToolKitController::class, 'destroyItem'])
        ->name('standard-tool-kits.items.destroy');
    Route::resource('standard-tool-kits', StandardToolKitController::class)
        ->parameters(['standard-tool-kits' => 'standardToolKit'])
        ->except(['destroy']);

    Route::patch('/tool-categories/{toolCategory}/deactivate', [ToolCategoryController::class, 'deactivate'])
        ->name('tool-categories.deactivate');
    Route::resource('tool-categories', ToolCategoryController::class)
        ->parameters(['tool-categories' => 'toolCategory'])
        ->except(['destroy']);

    Route::patch('/tool-types/{toolType}/deactivate', [ToolTypeController::class, 'deactivate'])
        ->name('tool-types.deactivate');
    Route::resource('tool-types', ToolTypeController::class)
        ->parameters(['tool-types' => 'toolType'])
        ->except(['destroy']);
});

require __DIR__.'/auth.php';
