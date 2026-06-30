<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SettingController extends Controller
{
    // ──────────────────────────────────────────────
    // User Management
    // ──────────────────────────────────────────────

    /**
     * Tampilkan daftar pengguna.
     */
    public function usersIndex()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::all();
        return view('settings.users.index', compact('users', 'roles'));
    }

    /**
     * Tampilkan form buat user baru.
     */
    public function usersCreate()
    {
        $roles = Role::all();
        return view('settings.users.create', compact('roles'));
    }

    /**
     * Simpan user baru ke database.
     */
    public function usersStore(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'is_active' => true,
        ]);

        $user->assignRole($request->role);

        return redirect()->route('settings.users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit user.
     */
    public function usersEdit(User $user)
    {
        $roles = Role::all();
        return view('settings.users.edit', compact('user', 'roles'));
    }

    /**
     * Update data user.
     */
    public function usersUpdate(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        return redirect()->route('settings.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Nonaktifkan / hapus user (soft delete).
     */
    public function usersDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();
        return redirect()->route('settings.users')->with('success', 'Pengguna berhasil dinonaktifkan.');
    }

    // ──────────────────────────────────────────────
    // Clinic Settings
    // ──────────────────────────────────────────────

    /**
     * Tampilkan form pengaturan klinik.
     */
    public function clinicIndex()
    {
        $settings = [
            'clinic_name'           => Setting::getValue('clinic_name', 'SIKA Klinik & Apotek'),
            'clinic_address'        => Setting::getValue('clinic_address', ''),
            'clinic_phone'          => Setting::getValue('clinic_phone', ''),
            'clinic_email'          => Setting::getValue('clinic_email', ''),
            'clinic_doctor'         => Setting::getValue('clinic_doctor', ''),
            'clinic_logo'           => Setting::getValue('clinic_logo', ''),
            'registration_fee'      => Setting::getValue('registration_fee', '30000'),
            'expiry_warning_days'   => Setting::getValue('expiry_warning_days', '90'),
            'receipt_footer_note'   => Setting::getValue('receipt_footer_note', 'Terima kasih atas kunjungan Anda. Semoga lekas sembuh!'),
        ];
        return view('settings.clinic', compact('settings'));
    }

    /**
     * Simpan pengaturan klinik.
     */
    public function clinicUpdate(Request $request)
    {
        $request->validate([
            'clinic_name'         => 'required|string|max:200',
            'clinic_address'      => 'nullable|string|max:500',
            'clinic_phone'        => 'nullable|string|max:30',
            'clinic_email'        => 'nullable|email|max:100',
            'clinic_doctor'       => 'nullable|string|max:150',
            'registration_fee'    => 'required|numeric|min:0',
            'expiry_warning_days' => 'required|integer|min:7|max:365',
            'receipt_footer_note' => 'nullable|string|max:500',
        ]);

        $keys = [
            'clinic_name', 'clinic_address', 'clinic_phone', 'clinic_email',
            'clinic_doctor', 'registration_fee', 'expiry_warning_days', 'receipt_footer_note',
        ];

        foreach ($keys as $key) {
            Setting::setValue($key, $request->input($key, ''));
        }

        return redirect()->route('settings.clinic')->with('success', 'Pengaturan klinik berhasil disimpan.');
    }

    // ──────────────────────────────────────────────
    // Notification Data (for navbar)
    // ──────────────────────────────────────────────

    /**
     * JSON endpoint untuk notifikasi stok dan expired.
     */
    public function notifications()
    {
        $lowStockCount = \App\Models\Medicine::active()->get()->filter(function ($m) {
            return $m->total_stock <= $m->minimum_stock;
        })->count();

        $expiryWarningDays = (int) Setting::getValue('expiry_warning_days', 90);
        $expiringCount = \App\Models\MedicineBatch::available()
            ->expiringSoon($expiryWarningDays)
            ->count();

        return response()->json([
            'low_stock_count'   => $lowStockCount,
            'expiring_count'    => $expiringCount,
            'total'             => $lowStockCount + $expiringCount,
        ]);
    }
}
