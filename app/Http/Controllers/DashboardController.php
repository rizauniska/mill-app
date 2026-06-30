<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Payment;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index()
    {
        $today = Carbon::today();

        // 1. Jumlah pasien hari ini
        $patientsTodayCount = Visit::whereDate('visit_date', $today)
            ->where('status', '!=', 'cancelled')
            ->count();

        // 2. Pendapatan hari ini per jenis
        $revenueRegistration = Payment::whereDate('payment_date', $today)
            ->where('payment_type', 'registration')
            ->sum('total_amount');

        $revenueLab = Payment::whereDate('payment_date', $today)
            ->where('payment_type', 'laboratory')
            ->sum('total_amount');

        $revenuePhysiotherapy = Payment::whereDate('payment_date', $today)
            ->where('payment_type', 'physiotherapy')
            ->sum('total_amount');

        $revenuePharmacy = Payment::whereDate('payment_date', $today)
            ->where('payment_type', 'pharmacy')
            ->sum('total_amount');

        // 3. Stok obat menipis (total stok <= minimum_stock)
        $lowStockMedicines = Medicine::active()->get()->filter(function ($medicine) {
            return $medicine->total_stock <= $medicine->minimum_stock;
        });

        // 4. Obat mendekati expired (<= 90 hari)
        $expiryWarningDays = (int) \App\Models\Setting::getValue('expiry_warning_days', 90);
        $expiringBatches = MedicineBatch::available()
            ->expiringSoon($expiryWarningDays)
            ->with('medicine')
            ->get();

        // 5. Riwayat kunjungan 7 hari terakhir (untuk grafik)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData['labels'][] = $date->translatedFormat('d M');
            $chartData['visits'][] = Visit::whereDate('visit_date', $date)
                ->where('status', '!=', 'cancelled')
                ->count();
        }

        return view('dashboard.index', compact(
            'patientsTodayCount',
            'revenueRegistration',
            'revenueLab',
            'revenuePhysiotherapy',
            'revenuePharmacy',
            'lowStockMedicines',
            'expiringBatches',
            'chartData'
        ));
    }
}
