<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Payment;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Setting;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman filter laporan.
     */
    public function index()
    {
        $startDate = today()->startOfMonth()->toDateString();
        $endDate = today()->toDateString();

        return view('reports.index', compact('startDate', 'endDate'));
    }

    /**
     * Ekspor laporan berdasarkan tipe dan format (Excel/PDF).
     */
    public function export(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:patients,income_registration,income_laboratory,income_physiotherapy,income_pharmacy,low_stock,expiring_medicine',
            'format'      => 'required|in:excel,pdf',
            'start_date'  => 'required_unless:report_type,low_stock,expiring_medicine|date|nullable',
            'end_date'    => 'required_unless:report_type,low_stock,expiring_medicine|date|after_or_equal:start_date|nullable',
        ]);

        $reportType = $request->report_type;
        $format = $request->format;
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : null;
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : null;

        return match ($reportType) {
            'patients'             => $this->exportPatients($format, $startDate, $endDate),
            'income_registration'  => $this->exportIncome($format, 'registration', $startDate, $endDate),
            'income_laboratory'    => $this->exportIncome($format, 'laboratory', $startDate, $endDate),
            'income_physiotherapy' => $this->exportIncome($format, 'physiotherapy', $startDate, $endDate),
            'income_pharmacy'      => $this->exportIncome($format, 'pharmacy', $startDate, $endDate),
            'low_stock'            => $this->exportLowStock($format),
            'expiring_medicine'    => $this->exportExpiringMedicine($format),
        };
    }

    /**
     * Laporan Kunjungan Pasien.
     */
    private function exportPatients($format, $start, $end)
    {
        $visits = Visit::with(['patient', 'creator'])
            ->whereBetween('visit_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->orderBy('visit_date', 'asc')
            ->get();

        $title = 'Laporan Kunjungan Pasien (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')';

        if ($format === 'excel') {
            return (new FastExcel($visits))->download('laporan-kunjungan-pasien.xlsx', function ($v) {
                return [
                    'Tanggal Kunjungan' => $v->visit_date->format('d-m-Y'),
                    'No. Rekam Medis'   => $v->patient->medical_record_number,
                    'Nama Pasien'       => $v->patient->name,
                    'Jenis Kelamin'     => $v->patient->gender === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tipe Kunjungan'    => $v->visit_type === 'examination' ? 'Pemeriksaan' : 'Permintaan Obat',
                    'Status Kunjungan'  => ucfirst($v->status),
                    'Keluhan'           => $v->complaint ?? '—',
                    'Diagnosis'         => $v->diagnosis ?? '—',
                    'Petugas Pendaftar' => $v->creator->name ?? '—',
                ];
            });
        }

        $pdf = Pdf::loadView('reports.pdf_patients', compact('visits', 'title', 'start', 'end'));
        return $pdf->download('laporan-kunjungan-pasien.pdf');
    }

    /**
     * Laporan Pendapatan Kasir.
     */
    private function exportIncome($format, $type, $start, $end)
    {
        $payments = Payment::with(['patient', 'cashier'])
            ->whereBetween('payment_date', [$start, $end])
            ->where('payment_type', $type)
            ->orderBy('payment_date', 'asc')
            ->get();

        $typeLabel = match ($type) {
            'registration'  => 'Kasir Pendaftaran',
            'laboratory'    => 'Pemeriksaan Lab',
            'physiotherapy' => 'Fisioterapi',
            'pharmacy'      => 'Apotek',
        };

        $title = 'Laporan Pendapatan ' . $typeLabel . ' (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')';

        if ($format === 'excel') {
            return (new FastExcel($payments))->download('laporan-pendapatan-' . $type . '.xlsx', function ($p) {
                return [
                    'No. Invoice'       => $p->payment_number,
                    'Tanggal Bayar'     => $p->payment_date->format('d-m-Y H:i'),
                    'No. RM'            => $p->patient ? $p->patient->medical_record_number : '—',
                    'Nama Pasien'       => $p->patient ? $p->patient->name : 'Walk-In / OTC',
                    'Metode Pembayaran' => strtoupper($p->payment_method),
                    'Total Tagihan'     => (float) $p->total_amount,
                    'Kasir'             => $p->cashier->name ?? '—',
                    'Catatan'           => $p->notes ?? '—',
                ];
            });
        }

        $pdf = Pdf::loadView('reports.pdf_income', compact('payments', 'title', 'start', 'end', 'typeLabel'));
        return $pdf->download('laporan-pendapatan-' . $type . '.pdf');
    }

    /**
     * Laporan Stok Obat Menipis.
     */
    private function exportLowStock($format)
    {
        $medicines = Medicine::active()->get()->filter(function ($m) {
            return $m->total_stock <= $m->minimum_stock;
        });

        $title = 'Laporan Stok Obat Menipis (Stok ≤ Batas Minimum)';

        if ($format === 'excel') {
            return (new FastExcel($medicines))->download('laporan-stok-menipis.xlsx', function ($m) {
                return [
                    'Kode Obat'     => $m->code,
                    'Nama Obat'     => $m->name,
                    'Kategori/Tipe' => ucfirst($m->type),
                    'Satuan'        => $m->unit,
                    'Harga Jual'    => (float) $m->selling_price,
                    'Stok Saat Ini' => $m->total_stock,
                    'Batas Minimum' => $m->minimum_stock,
                ];
            });
        }

        $pdf = Pdf::loadView('reports.pdf_low_stock', compact('medicines', 'title'));
        return $pdf->download('laporan-stok-obat-menipis.pdf');
    }

    /**
     * Laporan Obat Mendekati Kadaluarsa.
     */
    private function exportExpiringMedicine($format)
    {
        $days = (int) Setting::getValue('expiry_warning_days', 90);
        $batches = MedicineBatch::available()
            ->expiringSoon($days)
            ->with('medicine')
            ->get();

        $title = 'Laporan Obat Mendekati Kedaluwarsa (≤ ' . $days . ' Hari)';

        if ($format === 'excel') {
            return (new FastExcel($batches))->download('laporan-obat-expiring.xlsx', function ($b) {
                return [
                    'Kode Obat'      => $b->medicine->code,
                    'Nama Obat'      => $b->medicine->name,
                    'Nomor Batch'    => $b->batch_number,
                    'Tgl Kedaluwarsa' => $b->expiry_date->format('d-m-Y'),
                    'Sisa Hari'      => $b->days_until_expiry,
                    'Jumlah Stok'    => $b->current_quantity,
                    'Satuan'         => $b->medicine->unit,
                ];
            });
        }

        $pdf = Pdf::loadView('reports.pdf_expiring_medicine', compact('batches', 'title', 'days'));
        return $pdf->download('laporan-obat-expiring.pdf');
    }
}
