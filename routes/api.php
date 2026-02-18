<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HealthController;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CenterController;
use App\Http\Controllers\Api\V1\UserController;

use App\Http\Controllers\Api\V1\CompanyController;
use App\Http\Controllers\Api\V1\TruckController;
use App\Http\Controllers\Api\V1\DriverController;
use App\Http\Controllers\Api\V1\PartyController;

use App\Http\Controllers\Api\V1\LoadController;

use App\Http\Controllers\Api\V1\QueueController;
use App\Http\Controllers\Api\V1\DispatchController;

use App\Http\Controllers\Api\V1\RegistrationTicketController;
use App\Http\Controllers\Api\V1\LoadingTicketController;
use App\Http\Controllers\Api\V1\PassingTicketController;
use App\Http\Controllers\Api\V1\WorkTicketController;
use App\Http\Controllers\Api\V1\SleepTicketController;
use App\Http\Controllers\Api\V1\ThirdCountryTicketController;

use App\Http\Controllers\Api\V1\ViolationController;
use App\Http\Controllers\Api\V1\ViolationTypeController;
use App\Http\Controllers\Api\V1\ViolationStateController;

use App\Http\Controllers\Api\V1\FinanceAccountController;
use App\Http\Controllers\Api\V1\FinanceTransactionController;
use App\Http\Controllers\Api\V1\RefundController;
use App\Http\Controllers\Api\V1\ReceiptController;

use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\LogController;

Route::prefix('v1')->group(function () {

    // ✅ Health (بدون auth)
    Route::get('/health', [HealthController::class, 'show']);
    Route::post('/auth/login', [AuthController::class, 'login']);


    // ✅ Authenticated فقط (بدون resolve.center)
    Route::middleware(['auth:sanctum'])->group(function () {

        // بدل الـ closure
        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);
    });

    /**
     * ✅ Protected v1 (ترتيبنا الصحيح عبر group جاهز من bootstrap/app.php):
     * auth -> resolve.center -> audit
     */
    Route::middleware(['api.v1'])->group(function () {

        // -------------------------
        // Centers (super_admin عادة)
        // -------------------------
        Route::get('/centers', [CenterController::class, 'index'])
            ->middleware('permission:centers.view');

        Route::post('/centers', [CenterController::class, 'store'])
            ->middleware('permission:centers.manage');

        Route::get('/centers/{center}', [CenterController::class, 'show'])
            ->middleware('permission:centers.view');

        Route::put('/centers/{center}', [CenterController::class, 'update'])
            ->middleware('permission:centers.manage');

        Route::delete('/centers/{center}', [CenterController::class, 'destroy'])
            ->middleware('permission:centers.manage');
        // -------------------------
        // Users (موظفي المركز)
        // -------------------------
        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->middleware('permission:users.view');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.update');

        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
            ->middleware('permission:users.suspend');

        //     // -------------------------
        //     // Companies
        //     // -------------------------
        //     Route::get('/companies', [CompanyController::class, 'index'])
        //         ->middleware('permission:companies.view');

        //     Route::post('/companies', [CompanyController::class, 'store'])
        //         ->middleware('permission:companies.create');

        //     Route::get('/companies/{company}', [CompanyController::class, 'show'])
        //         ->middleware('permission:companies.view');

        //     Route::put('/companies/{company}', [CompanyController::class, 'update'])
        //         ->middleware('permission:companies.update');

        //     Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])
        //         ->middleware('permission:companies.delete');

        //     Route::post('/companies/{company}/cancel-request', [CompanyController::class, 'cancelRequest'])
        //         ->middleware('permission:companies.cancel.request');

        //     Route::post('/companies/{company}/cancel-approve', [CompanyController::class, 'cancelApprove'])
        //         ->middleware('permission:companies.cancel.approve');

        // -------------------------
        // Trucks
        // -------------------------
        Route::get('/trucks', [TruckController::class, 'index'])
            ->middleware('permission:trucks.view');

        Route::post('/trucks', [TruckController::class, 'store'])
            ->middleware('permission:trucks.create');

        Route::get('/trucks/{truck}', [TruckController::class, 'show'])
            ->middleware('permission:trucks.view');

        Route::put('/trucks/{truck}', [TruckController::class, 'update'])
            ->middleware('permission:trucks.update');

        Route::delete('/trucks/{truck}', [TruckController::class, 'destroy'])
            ->middleware('permission:trucks.delete');

        //     // -------------------------
        //     // Drivers
        //     // -------------------------
        //     Route::get('/drivers', [DriverController::class, 'index'])
        //         ->middleware('permission:drivers.view');

        //     Route::post('/drivers', [DriverController::class, 'store'])
        //         ->middleware('permission:drivers.create');

        //     // ✅ لازم تكون قبل /drivers/{driver}
        //     Route::get('/drivers/lookup/{code}', [DriverController::class, 'lookupByCode'])
        //         ->middleware('permission:drivers.lookup.code');

        //     Route::get('/drivers/{driver}', [DriverController::class, 'show'])
        //         ->middleware('permission:drivers.view')
        //         ->whereNumber('driver');

        //     Route::put('/drivers/{driver}', [DriverController::class, 'update'])
        //         ->middleware('permission:drivers.update')
        //         ->whereNumber('driver');

        //     Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])
        //         ->middleware('permission:drivers.delete')
        //         ->whereNumber('driver');

        //     // -------------------------
        //     // Parties (جهات التعامل / Dest)
        //     // -------------------------
        //     Route::get('/parties', [PartyController::class, 'index'])
        //         ->middleware('permission:parties.view');

        //     Route::post('/parties', [PartyController::class, 'store'])
        //         ->middleware('permission:parties.create');

        //     Route::get('/parties/{party}', [PartyController::class, 'show'])
        //         ->middleware('permission:parties.view');

        //     Route::put('/parties/{party}', [PartyController::class, 'update'])
        //         ->middleware('permission:parties.update');

        //     Route::delete('/parties/{party}', [PartyController::class, 'destroy'])
        //         ->middleware('permission:parties.delete');

        //     // -------------------------
        //     // Loads
        //     // -------------------------
        //     Route::get('/loads', [LoadController::class, 'index'])
        //         ->middleware('permission:loads.view');

        //     Route::post('/loads', [LoadController::class, 'store'])
        //         ->middleware('permission:loads.create');

        //     Route::get('/loads/{load}', [LoadController::class, 'show'])
        //         ->middleware('permission:loads.view');

        //     Route::put('/loads/{load}', [LoadController::class, 'update'])
        //         ->middleware('permission:loads.update');

        //     Route::patch('/loads/{load}/status', [LoadController::class, 'updateStatus'])
        //         ->middleware('permission:loads.update'); // داخلها تتحقق من: pause/complete/cancel حسب الحالة

        //     // -------------------------
        //     // Tickets - Registration
        //     // -------------------------
        //     Route::post('/tickets/registration', [RegistrationTicketController::class, 'store'])
        //         ->middleware('permission:tickets.registration.issue');

        //     Route::get('/tickets/registration', [RegistrationTicketController::class, 'index'])
        //         ->middleware('permission:queue.view');

        //     Route::get('/tickets/registration/{ticket}', [RegistrationTicketController::class, 'show'])
        //         ->middleware('permission:queue.view');

        //     Route::post('/tickets/registration/{ticket}/cancel', [RegistrationTicketController::class, 'cancel'])
        //         ->middleware('permission:tickets.registration.cancel');

        //     Route::post('/tickets/registration/{ticket}/override', [RegistrationTicketController::class, 'overrideRequirements'])
        //         ->middleware('permission:tickets.registration.override.requirements');

        //     // -------------------------
        //     // Queue (الدور)
        //     // -------------------------
        //     Route::get('/queue', [QueueController::class, 'index'])
        //         ->middleware('permission:queue.view');

        //     Route::patch('/queue/{item}/status', [QueueController::class, 'updateStatus'])
        //         ->middleware('permission:queue.manage');

        //     Route::post('/queue/{item}/scratch', [QueueController::class, 'scratch'])
        //         ->middleware('permission:queue.scratch');

        //     Route::post('/queue/{item}/ban', [QueueController::class, 'ban'])
        //         ->middleware('permission:queue.ban');

        //     // -------------------------
        //     // Dispatch (شاشة القطع)
        //     // -------------------------
        //     Route::get('/dispatch/loads', [DispatchController::class, 'loads'])
        //         ->middleware('permission:dispatch.view');

        //     Route::get('/dispatch/loads/{load}/eligible-trucks', [DispatchController::class, 'eligibleTrucks'])
        //         ->middleware('permission:dispatch.view');

        //     // -------------------------
        //     // Tickets - Loading / Passing / Work / Sleep / Third-country
        //     // -------------------------
        //     Route::post('/tickets/loading', [LoadingTicketController::class, 'store'])
        //         ->middleware('permission:tickets.loading.issue');

        //     Route::post('/tickets/passing', [PassingTicketController::class, 'store'])
        //         ->middleware('permission:tickets.passing.issue');

        //     Route::post('/tickets/work', [WorkTicketController::class, 'store'])
        //         ->middleware('permission:tickets.work.issue');

        //     Route::post('/tickets/sleep/compute', [SleepTicketController::class, 'compute'])
        //         ->middleware('permission:tickets.sleep.issue');

        //     Route::post('/tickets/third-country', [ThirdCountryTicketController::class, 'store'])
        //         ->middleware('permission:tickets.third_country.issue');

        //     Route::post('/tickets/third-country/{ticket}/approve', [ThirdCountryTicketController::class, 'approve'])
        //         ->middleware('permission:tickets.third_country.approve');

        //     // -------------------------
        //     // Violations
        //     // -------------------------
        //     Route::get('/violations', [ViolationController::class, 'index'])
        //         ->middleware('permission:violations.view');

        //     Route::post('/violations', [ViolationController::class, 'store'])
        //         ->middleware('permission:violations.create');

        //     Route::post('/violations/{violation}/settle', [ViolationController::class, 'settle'])
        //         ->middleware('permission:violations.settle');

        //     // Dictionaries (super_admin عادة)
        //     Route::get('/violation-types', [ViolationTypeController::class, 'index'])
        //         ->middleware('permission:violations.view');

        //     Route::post('/violation-types', [ViolationTypeController::class, 'store'])
        //         ->middleware('permission:violation_types.manage');

        //     Route::get('/violation-states', [ViolationStateController::class, 'index'])
        //         ->middleware('permission:violations.view');

        //     Route::post('/violation-states', [ViolationStateController::class, 'store'])
        //         ->middleware('permission:violation_states.manage');

        //     // -------------------------
        //     // Finance
        //     // -------------------------
        //     Route::get('/finance/accounts', [FinanceAccountController::class, 'index'])
        //         ->middleware('permission:finance.accounts.view');

        //     Route::post('/finance/accounts', [FinanceAccountController::class, 'store'])
        //         ->middleware('permission:finance.accounts.manage');

        //     Route::get('/finance/transactions', [FinanceTransactionController::class, 'index'])
        //         ->middleware('permission:finance.transactions.view');

        //     Route::post('/finance/transactions', [FinanceTransactionController::class, 'store'])
        //         ->middleware('permission:finance.transactions.create');

        //     Route::post('/finance/refunds', [RefundController::class, 'store'])
        //         ->middleware('permission:finance.refunds.create');

        //     Route::get('/finance/receipts/{transaction}/print', [ReceiptController::class, 'print'])
        //         ->middleware('permission:finance.receipts.print');

        //     // -------------------------
        //     // Reports
        //     // -------------------------
        //     Route::get('/reports/center', [ReportController::class, 'center'])
        //         ->middleware('permission:reports.center.view');

        //     // -------------------------
        //     // Logs (super_admin فقط)
        //     // -------------------------
        //     Route::get('/logs', [LogController::class, 'index'])
        //         ->middleware('permission:logs.view');
        // });
    });
});
