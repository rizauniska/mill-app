<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\LabTestController;
use App\Http\Controllers\PhysiotherapyServiceController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\LabResultController;
use App\Http\Controllers\MedicationRequestController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\OtcSaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MedicalCertificateController;
use Illuminate\Support\Facades\Route;

// Redirect / to login or dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Wilayah Indonesia API (lokal, tidak perlu login) ──────────────────────
Route::prefix('api/wilayah')->name('api.wilayah.')->group(function () {
    // GET /api/wilayah/provinces
    Route::get('/provinces', function () {
        $file = public_path('data/wilayah/provinces.json');
        if (!file_exists($file)) {
            return response()->json(['error' => 'Data provinsi belum tersedia'], 404);
        }
        return response()->json(json_decode(file_get_contents($file)))
            ->header('Cache-Control', 'public, max-age=86400');
    })->name('provinces');

    // GET /api/wilayah/regencies/{provinceId}
    Route::get('/regencies/{provinceId}', function (string $provinceId) {
        if (!ctype_digit($provinceId)) {
            return response()->json(['error' => 'ID tidak valid'], 400);
        }
        $file = public_path("data/wilayah/regencies/{$provinceId}.json");
        if (!file_exists($file)) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
        return response()->json(json_decode(file_get_contents($file)))
            ->header('Cache-Control', 'public, max-age=86400');
    })->name('regencies');
});

// Dashboard Route
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('patients', PatientController::class);
    Route::resource('medicines', MedicineController::class);

    // Stock Management Routes
    Route::get('/stock/in', [StockController::class, 'showStockIn'])->name('stock.in');
    Route::post('/stock/in', [StockController::class, 'storeStockIn']);
    Route::get('/stock/batches', [StockController::class, 'showBatches'])->name('stock.batches');

    // Master Data: Lab Tests & Physiotherapy Services
    Route::resource('lab-tests', LabTestController::class)->except(['show']);
    Route::resource('physiotherapy-services', PhysiotherapyServiceController::class)->except(['show']);

    // WA Reservation Routes
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/search-patient', [ReservationController::class, 'searchPatient'])->name('reservations.search-patient');
    Route::post('/reservations/{reservation}/check-in', [ReservationController::class, 'checkIn'])->name('reservations.check-in');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Queue Management Routes
    Route::get('/queues', [QueueController::class, 'index'])->name('queues.index');
    Route::post('/queues/walk-in', [QueueController::class, 'walkIn'])->name('queues.walk-in');
    Route::get('/queues/search-patient', [QueueController::class, 'searchPatient'])->name('queues.search-patient');
    Route::post('/queues/{queue}/call', [QueueController::class, 'call'])->name('queues.call');
    Route::post('/queues/{queue}/serve', [QueueController::class, 'serve'])->name('queues.serve');
    Route::post('/queues/{queue}/done', [QueueController::class, 'done'])->name('queues.done');
    Route::post('/queues/{queue}/skip', [QueueController::class, 'skip'])->name('queues.skip');

    // Visit Management Routes
    Route::resource('visits', VisitController::class)->only(['index', 'show']);
    Route::post('/visits/{visit}/status', [VisitController::class, 'updateStatus'])->name('visits.update-status');
    Route::post('/visits/{visit}/notes', [VisitController::class, 'updateNotes'])->name('visits.update-notes');
    Route::post('/visits/{visit}/physiotherapy', [VisitController::class, 'addPhysiotherapy'])->name('visits.add-physiotherapy');

    // Laboratory Routes
    Route::get('/laboratorium', [LabResultController::class, 'index'])->name('lab.index');
    Route::get('/laboratorium/{visit}/create', [LabResultController::class, 'create'])->name('lab.create');
    Route::post('/laboratorium/{visit}', [LabResultController::class, 'store'])->name('lab.store');
    Route::get('/laboratorium/{visit}/print', [LabResultController::class, 'print'])->name('lab.print');

    // Medication Request Routes
    Route::get('/medication-requests', [MedicationRequestController::class, 'index'])->name('medication-requests.index');
    Route::post('/medication-requests', [MedicationRequestController::class, 'store'])->name('medication-requests.store');
    Route::post('/medication-requests/{medicationRequest}/decide', [MedicationRequestController::class, 'decide'])->name('medication-requests.decide');

    // Prescription Routes
    Route::resource('prescriptions', PrescriptionController::class)->except(['create', 'store', 'destroy']);
    Route::post('/prescriptions/{prescription}/dispense', [PrescriptionController::class, 'dispense'])->name('prescriptions.dispense');

    // OTC Sales Routes
    Route::resource('otc-sales', OtcSaleController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/otc-sales/{otcSale}/print', [OtcSaleController::class, 'print'])->name('otc-sales.print');

    // Payment Routes
    Route::get('/payments/registration', [PaymentController::class, 'registrationIndex'])->name('payments.registration');
    Route::get('/payments/registration/{visit}/pay', [PaymentController::class, 'registrationPayForm'])->name('payments.registration.pay');
    Route::post('/payments/registration/{visit}/pay', [PaymentController::class, 'registrationPayStore'])->name('payments.registration.pay.store');
    Route::get('/payments/pharmacy', [PaymentController::class, 'pharmacyIndex'])->name('payments.pharmacy');
    Route::get('/payments/pharmacy/{prescription}/pay', [PaymentController::class, 'pharmacyPayForm'])->name('payments.pharmacy.pay');
    Route::post('/payments/pharmacy/{prescription}/pay', [PaymentController::class, 'pharmacyPayStore'])->name('payments.pharmacy.pay.store');
    Route::get('/payments/{payment}/print', [PaymentController::class, 'print'])->name('payments.print');

    // Report Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Settings: User Management
    Route::get('/settings/users', [SettingController::class, 'usersIndex'])->name('settings.users');
    Route::get('/settings/users/create', [SettingController::class, 'usersCreate'])->name('settings.users.create');
    Route::post('/settings/users', [SettingController::class, 'usersStore'])->name('settings.users.store');
    Route::get('/settings/users/{user}/edit', [SettingController::class, 'usersEdit'])->name('settings.users.edit');
    Route::put('/settings/users/{user}', [SettingController::class, 'usersUpdate'])->name('settings.users.update');
    Route::delete('/settings/users/{user}', [SettingController::class, 'usersDestroy'])->name('settings.users.destroy');

    // Settings: Clinic Configuration
    Route::get('/settings/clinic', [SettingController::class, 'clinicIndex'])->name('settings.clinic');
    Route::put('/settings/clinic', [SettingController::class, 'clinicUpdate'])->name('settings.clinic.update');

    // Notifications JSON (for navbar badge)
    Route::get('/api/notifications', [SettingController::class, 'notifications'])->name('api.notifications');

    // Surat Keterangan Berobat
    Route::resource('medical-certificates', MedicalCertificateController::class);
    Route::get('medical-certificates/{medicalCertificate}/print', [MedicalCertificateController::class, 'print'])->name('medical-certificates.print');
    Route::get('api/medical-certificates/next-number', [MedicalCertificateController::class, 'nextNumber'])->name('medical-certificates.next-number');
});
