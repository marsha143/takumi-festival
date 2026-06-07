<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\CompetitionController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\PaymentSettingController;

use App\Http\Controllers\Participant\CompetitionController as ParticipantCompetitionController;
use App\Http\Controllers\Participant\CompetitionRegistrationController;
use App\Http\Controllers\Participant\MyRegistrationController;
use App\Http\Controllers\Participant\PaymentController;

Route::get('/', function () {
    return redirect()->route('login');
});


// =================== AUTH ===================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'index'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.store');
});


// =================== ADMIN ===================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', function () {

            $stats = [
                'total'        => \App\Models\Registration::count(),
                'pending'      => \App\Models\Registration::where('verification_status', 'waiting')->count(),
                'verified'     => \App\Models\Registration::where('verification_status', 'verified')->count(),
                'rejected'     => \App\Models\Registration::where('verification_status', 'rejected')->count(),
                'competitions' => \App\Models\Competition::count(),
            ];

            return view('admin.dashboard.index', compact('stats'));

        })->name('dashboard');


        // =================== COMPETITION ===================

        Route::resource('competitions', CompetitionController::class);


        // =================== PAYMENT SETTING ===================

        Route::resource('payment-settings', PaymentSettingController::class);


        // =================== PARTICIPANTS ===================

        Route::prefix('participants')
            ->name('participants.')
            ->group(function () {

                Route::get(
                    '/',
                    [ParticipantController::class, 'index']
                )->name('index');

                Route::get(
                    '/export-excel',
                    [ParticipantController::class, 'exportExcel']
                )->name('exportExcel');

                Route::get(
                    '/export-pdf',
                    [ParticipantController::class, 'exportPdf']
                )->name('exportPdf');

                Route::get(
                    '/export',
                    [ParticipantController::class, 'export']
                )->name('export');

                Route::get(
                    '/{registration}',
                    [ParticipantController::class, 'show']
                )->name('show');

                Route::patch(
                    '/{registration}/verification',
                    [ParticipantController::class, 'updateVerification']
                )->name('verification');

                Route::patch(
                    '/{registration}/payment',
                    [ParticipantController::class, 'updatePayment']
                )->name('payment');

                Route::delete(
                    '/{registration}',
                    [ParticipantController::class, 'destroy']
                )->name('destroy');
            });
    });


// =================== PARTICIPANT ===================

Route::prefix('participant')
    ->name('participant.')
    ->middleware(['auth', 'participant'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('participant.dashboard.index');
        })->name('dashboard');


        Route::get(
            '/competitions',
            [ParticipantCompetitionController::class, 'index']
        )->name('competitions.index');


        Route::get(
            '/competitions/{competition}/register',
            [CompetitionRegistrationController::class, 'create']
        )->name('competitions.register');


        Route::post(
            '/competitions/{competition}/register',
            [CompetitionRegistrationController::class, 'store']
        )->name('competitions.register.store');


        Route::get(
            '/registrations',
            [MyRegistrationController::class, 'index']
        )->name('registrations.index');


        Route::get(
            '/registrations/{registration}',
            [MyRegistrationController::class, 'show']
        )->name('registrations.show');


        Route::get(
            '/registrations/{registration}/payment',
            [PaymentController::class, 'show']
        )->name('registrations.payment');


        Route::post(
            '/registrations/{registration}/payment',
            [PaymentController::class, 'store']
        )->name('registrations.payment.store');
    });


// =================== LOGOUT ===================

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
