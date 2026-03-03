<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HealthController;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CenterController;
use App\Http\Controllers\Api\V1\MonitoringPointController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\CompanyController;
use App\Http\Controllers\Api\V1\TruckController;
use App\Http\Controllers\Api\V1\DriverController;
use App\Http\Controllers\Api\V1\ColorController;
use App\Http\Controllers\Api\V1\TruckTypeController;
use App\Http\Controllers\Api\V1\TruckMakerController;
use App\Http\Controllers\Api\V1\DestinationsController;

use App\Http\Controllers\Api\V1\LoadController;
use App\Http\Controllers\Api\V1\QueueController;
use App\Http\Controllers\Api\V1\RegistrationTicketController;
use App\Http\Controllers\Api\V1\LoadingTicketController;
use App\Http\Controllers\Api\V1\OvernightTicketController;
use App\Http\Controllers\Api\V1\PassTicketController;
use App\Http\Controllers\Api\V1\WorkingTicketController;
use App\Http\Controllers\Api\V1\FinancialController;

use App\Http\Controllers\Api\V1\TicketTypeController;
use App\Http\Controllers\Api\V1\GoodsTypeController;
use App\Http\Controllers\Api\V1\LoadStateController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\PermissionController;

Route::prefix('v1')->group(function () {

    // Public
    Route::apiResource('destinations', DestinationsController::class);
    Route::get('/health', [HealthController::class, 'show']);
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

    // Auth only
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
    });

    // Protected (auth + resolve.center + audit)
    Route::middleware(['api.v1'])->group(function () {

        // ── Centers ────────────────────────────────────────────────
        Route::get('/centers', [CenterController::class, 'index'])->middleware('permission:centers.view');
        Route::post('/centers', [CenterController::class, 'store'])->middleware('permission:centers.manage');
        Route::get('/centers/{center}', [CenterController::class, 'show'])->middleware('permission:centers.view');
        Route::put('/centers/{center}', [CenterController::class, 'update'])->middleware('permission:centers.manage');
        Route::delete('/centers/{center}', [CenterController::class, 'destroy'])->middleware('permission:centers.manage');

        // ── Monitoring Points ───────────────────────────────────────
        Route::get('/monitoring-points', [MonitoringPointController::class, 'index'])->middleware('permission:queue.view');
        Route::post('/monitoring-points', [MonitoringPointController::class, 'store'])->middleware('permission:queue.manage');
        Route::get('/monitoring-points/{point}', [MonitoringPointController::class, 'show'])->middleware('permission:queue.view')->whereNumber('point');
        Route::put('/monitoring-points/{point}', [MonitoringPointController::class, 'update'])->middleware('permission:queue.manage')->whereNumber('point');
        Route::delete('/monitoring-points/{point}', [MonitoringPointController::class, 'destroy'])->middleware('permission:queue.manage')->whereNumber('point');

        // ── Users ───────────────────────────────────────────────────
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create');
        Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:users.view');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.update');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->middleware('permission:users.suspend');

        // ── Companies ──────────────────────────────────────────────
        Route::get('/companies', [CompanyController::class, 'index'])->middleware('permission:companies.view');
        Route::post('/companies', [CompanyController::class, 'store'])->middleware('permission:companies.create');
        Route::get('/companies/{company}', [CompanyController::class, 'show'])->middleware('permission:companies.view');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->middleware('permission:companies.update');
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->middleware('permission:companies.delete');

        // ── Truck Dictionaries ─────────────────────────────────────
        Route::get('/colors', [ColorController::class, 'index'])->middleware('permission:trucks.view');
        Route::get('/truck-types', [TruckTypeController::class, 'index'])->middleware('permission:trucks.view');
        Route::get('/truck-makers', [TruckMakerController::class, 'index'])->middleware('permission:trucks.view');

        // ── Trucks ─────────────────────────────────────────────────
        Route::get('/trucks', [TruckController::class, 'index'])->middleware('permission:trucks.view');
        Route::post('/trucks', [TruckController::class, 'store'])->middleware('permission:trucks.create');
        Route::get('/trucks/{truck}', [TruckController::class, 'show'])->middleware('permission:trucks.view');
        Route::put('/trucks/{truck}', [TruckController::class, 'update'])->middleware('permission:trucks.update');
        Route::delete('/trucks/{truck}', [TruckController::class, 'destroy'])->middleware('permission:trucks.delete');
        Route::get('/trucks/{truck}/last-registration', [TruckController::class, 'lastRegistration'])->middleware('permission:trucks.view')->whereNumber('truck');

        // ── Drivers ────────────────────────────────────────────────
        Route::get('/drivers', [DriverController::class, 'index'])->middleware('permission:drivers.view');
        Route::post('/drivers', [DriverController::class, 'store'])->middleware('permission:drivers.create');
        Route::get('/drivers/lookup/{code}', [DriverController::class, 'lookupByCode'])->middleware('permission:drivers.lookup.code');
        Route::get('/drivers/{driver}', [DriverController::class, 'show'])->middleware('permission:drivers.view')->whereNumber('driver');
        Route::put('/drivers/{driver}', [DriverController::class, 'update'])->middleware('permission:drivers.update')->whereNumber('driver');
        Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])->middleware('permission:drivers.delete')->whereNumber('driver');

        // ── Loads ──────────────────────────────────────────────────
        Route::get('/loads', [LoadController::class, 'index'])->middleware('permission:loads.view');
        Route::post('/loads', [LoadController::class, 'store'])->middleware('permission:loads.create');
        Route::get('/loads/{load}', [LoadController::class, 'show'])->middleware('permission:loads.view');
        Route::put('/loads/{load}', [LoadController::class, 'update'])->middleware('permission:loads.update');
        Route::patch('/loads/{load}/status', [LoadController::class, 'updateStatus'])->middleware('permission:loads.update');
        Route::delete('/loads/{load}', [LoadController::class, 'destroy'])->middleware('permission:loads.delete');

        // ── Queue ──────────────────────────────────────────────────
        Route::get('/queue', [QueueController::class, 'index'])->middleware('permission:queue.view');
        Route::post('/queue', [QueueController::class, 'store'])->middleware('permission:queue.manage');
        Route::post('/queue/state', [QueueController::class, 'updateState'])->middleware('permission:queue.manage');
        Route::post('/queue/bulk-state', [QueueController::class, 'bulkState'])->middleware('permission:queue.manage');
        Route::post('/queue/reorder', [QueueController::class, 'reorder'])->middleware('permission:queue.manage');
        Route::post('/queue/reset', [QueueController::class, 'reset'])->middleware('permission:queue.manage');

        // ── Registration Tickets ───────────────────────────────────
        Route::get('/tickets/registration', [RegistrationTicketController::class, 'index'])->middleware('permission:queue.view');
        Route::post('/tickets/registration', [RegistrationTicketController::class, 'store'])->middleware('permission:tickets.registration.issue');
        Route::get('/tickets/registration/{ticket}', [RegistrationTicketController::class, 'show'])->middleware('permission:queue.view')->whereNumber('ticket');
        Route::patch('/tickets/registration/{ticket}', [RegistrationTicketController::class, 'pay'])->middleware('permission:finance.manage')->whereNumber('ticket');

        // ── Loading Tickets ────────────────────────────────────────
        Route::get('/tickets/loading', [LoadingTicketController::class, 'index'])->middleware('permission:finance.manage');
        Route::post('/tickets/loading', [LoadingTicketController::class, 'store'])->middleware('permission:finance.manage');
        Route::get('/tickets/loading/{ticket}', [LoadingTicketController::class, 'show'])->middleware('permission:finance.manage')->whereNumber('ticket');
        Route::patch('/tickets/loading/{ticket}/pay', [LoadingTicketController::class, 'pay'])->middleware('permission:finance.manage')->whereNumber('ticket');

        // ── Overnight Tickets ──────────────────────────────────────
        Route::post('/tickets/overnight', [OvernightTicketController::class, 'store'])->middleware('permission:finance.manage');
        Route::patch('/tickets/overnight/{ticket}/pay', [OvernightTicketController::class, 'pay'])->middleware('permission:finance.manage')->whereNumber('ticket');

        // ── Pass Tickets ───────────────────────────────────────────
        Route::patch('/tickets/pass/{ticket}/pay', [PassTicketController::class, 'pay'])->middleware('permission:finance.manage')->whereNumber('ticket');

        // ── Working Tickets ────────────────────────────────────────
        Route::get('/tickets/working', [WorkingTicketController::class, 'index'])->middleware('permission:finance.manage');
        Route::post('/tickets/working', [WorkingTicketController::class, 'store'])->middleware('permission:finance.manage');
        Route::patch('/tickets/working/{ticket}/pay', [WorkingTicketController::class, 'pay'])->middleware('permission:finance.manage')->whereNumber('ticket');

        // ── Financial ──────────────────────────────────────────────
        Route::get('/financial/tickets', [FinancialController::class, 'tickets'])->middleware('permission:finance.manage');
        Route::post('/financial/refund', [FinancialController::class, 'refund'])->middleware('permission:finance.manage');

        // ── Dictionaries ───────────────────────────────────────────
        Route::get('/ticket-types', [TicketTypeController::class, 'index'])->middleware('permission:queue.view');
        Route::patch('/ticket-types/{ticketType}', [TicketTypeController::class, 'update'])->middleware('permission:system.manage')->whereNumber('ticketType');

        Route::get('/goods-types', [GoodsTypeController::class, 'index'])->middleware('permission:loads.view');
        Route::get('/load-states', [LoadStateController::class, 'index'])->middleware('permission:loads.view');

        // ── Roles & Permissions ────────────────────────────────────
        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:system.manage');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:system.manage');
        Route::put('/roles/{id}', [RoleController::class, 'update'])->middleware('permission:system.manage')->whereNumber('id');

        Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:system.manage');
    });
});
