<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\JurnalKeuangan;
use App\Models\Payroll;
use App\Models\PengeluaranGudang;
use App\Models\PenjualanHarian;
use App\Models\Presensi;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HrmController extends Controller
{
    public function pegawaiIndex()
    {
        $pegawais = User::with('role')->orderBy('kode_pegawai')->orderBy('id')->get();
        $roles    = Role::all();
        return view('hrm.pegawai', compact('pegawais', 'roles'));
    }

    public function storePegawai(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|min:4',
            'role_id'           => 'required|exists:roles,id',
            'no_hp'             => 'required|string|max:20',
            'dokumen_identitas' => 'nullable|string|max:100',
            'gaji_pokok'        => 'required|numeric|min:0',
            'premi_per_ritase'  => 'nullable|numeric|min:0',
            'insentif_per_kg'   => 'nullable|numeric|min:0',
            'kasbon_karyawan'   => 'nullable|numeric|min:0',
            'status_aktif'      => 'required|boolean',
        ]);

        User::create([
            'kode_pegawai'      => User::generateKode(),
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role_id'           => $validated['role_id'],
            'no_hp'             => $validated['no_hp'],
            'dokumen_identitas' => $validated['dokumen_identitas'] ?? null,
            'gaji_pokok'        => $validated['gaji_pokok'],
            'premi_per_ritase'  => $validated['premi_per_ritase'] ?? 0,
            'insentif_per_kg'   => $validated['insentif_per_kg'] ?? 0,
            'kasbon_karyawan'   => $validated['kasbon_karyawan'] ?? 0,
            'status_aktif'      => $validated['status_aktif'],
        ]);

        return redirect()->route('hrm.pegawai')->with('success', 'Data Pegawai baru berhasil ditambahkan!');
    }

    public function updatePegawai(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'role_id'           => 'required|exists:roles,id',
            'no_hp'             => 'nullable|string|max:20',
            'dokumen_identitas' => 'nullable|string|max:100',
            'gaji_pokok'        => 'required|numeric|min:0',
            'premi_per_ritase'  => 'nullable|numeric|min:0',
            'insentif_per_kg'   => 'nullable|numeric|min:0',
            'kasbon_karyawan'   => 'nullable|numeric|min:0',
            'status_aktif'      => 'required|boolean',
        ]);

        $user->update($validated);
        return redirect()->route('hrm.pegawai')->with('success', "Profil & kompensasi {$user->name} berhasil diperbarui!");
    }

    /**
     * Presensi Harian & Jadwal Penugasan Rute Armada
     */
    public function presensiIndex(Request $request)
    {
        $tanggal  = $request->input('tanggal', now()->toDateString());
        $pegawais = User::with('role')->where('status_aktif', true)->orderBy('name')->get();
        $armadas  = Armada::orderBy('kode_armada')->get();
        $presensis = Presensi::with(['user.role', 'armada'])
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('user_id');

        $riwayat = Presensi::with(['user.role', 'armada'])
            ->latest('tanggal')->latest('id')->take(60)->get();

        return view('hrm.presensi', compact('tanggal', 'pegawais', 'armadas', 'presensis', 'riwayat'));
    }

    public function storePresensi(Request $request)
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'tanggal'    => 'required|date',
            'jam_masuk'  => 'nullable|string|max:10',
            'jam_keluar' => 'nullable|string|max:10',
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpha',
            'rute_tugas' => 'nullable|string|max:150',
            'armada_id'  => 'nullable|exists:armadas,id',
            'keterangan' => 'nullable|string|max:300',
        ]);

        Presensi::updateOrCreate(
            ['user_id' => $validated['user_id'], 'tanggal' => $validated['tanggal']],
            [
                'jam_masuk'  => ($validated['jam_masuk'] ?? null) ?: null,
                'jam_keluar' => ($validated['jam_keluar'] ?? null) ?: null,
                'status'     => $validated['status'],
                'rute_tugas' => ($validated['rute_tugas'] ?? null) ?: null,
                'armada_id'  => ($validated['armada_id'] ?? null) ?: null,
                'keterangan' => ($validated['keterangan'] ?? null) ?: null,
            ]
        );

        return redirect()->route('hrm.presensi', ['tanggal' => $validated['tanggal']])
            ->with('success', 'Data presensi & penugasan rute berhasil disimpan!');
    }

    /**
     * Temporal Event 2 PRD: Penggajian Bulanan (Tutup Buku Tanggal 28)
     * Formula: Gaji Pokok + (Premi Ritase) + (Insentif Kg Terjual) - Potongan Kasbon Karyawan
     */
    public function payrollIndex(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $payrolls = Payroll::with(['user.role', 'creator'])
            ->where('periode_bulan', $periode)
            ->orderBy('kode_payroll')
            ->get();

        $summary = [
            'jumlah_slip'  => $payrolls->count(),
            'total_gaji'   => $payrolls->sum('total_gaji_bersih'),
            'total_premi'  => $payrolls->sum('premi_ritase') + $payrolls->sum('insentif_kg'),
            'sudah_dibayar'=> $payrolls->where('status', 'Dibayarkan')->count(),
        ];

        return view('hrm.payroll', compact('periode', 'payrolls', 'summary'));
    }

    public function generatePayroll(Request $request)
    {
        $validated = $request->validate([
            'periode_bulan' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $periode = $validated['periode_bulan'];
        $start   = Carbon::createFromFormat('Y-m', $periode)->startOfMonth();
        $end     = $start->copy()->endOfMonth();

        $pegawais = User::where('status_aktif', true)->get();
        $generatedCount = 0;

        DB::transaction(function () use ($pegawais, $periode, $start, $end, &$generatedCount) {
            foreach ($pegawais as $emp) {
                $existing = Payroll::where('user_id', $emp->id)->where('periode_bulan', $periode)->first();
                if ($existing && $existing->status === 'Dibayarkan') {
                    continue; // Jangan timpa slip yang sudah dibayarkan
                }

                $hariHadir = Presensi::where('user_id', $emp->id)
                    ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                    ->where('status', 'Hadir')
                    ->count();

                $jumlahRitase = PengeluaranGudang::where('driver_id', $emp->id)
                    ->whereBetween('tgl_muat', [$start, $end])
                    ->count();

                $totalKgTerjual = round((float) PenjualanHarian::where('driver_id', $emp->id)
                    ->whereBetween('tanggal_transaksi', [$start, $end])
                    ->sum('berat_terjual_kg'), 2);

                $gajiPokok   = round((float) $emp->gaji_pokok, 2);
                $premiRitase = round($jumlahRitase * (float) $emp->premi_per_ritase, 2);
                $insentifKg  = round($totalKgTerjual * (float) $emp->insentif_per_kg, 2);
                $bruto       = $gajiPokok + $premiRitase + $insentifKg;
                $kasbon      = min($bruto, round((float) $emp->kasbon_karyawan, 2));
                $bersih      = max(0, round($bruto - $kasbon, 2));

                if ($existing) {
                    $existing->update([
                        'tanggal_generate'  => now()->toDateString(),
                        'hari_hadir'        => $hariHadir,
                        'jumlah_ritase'     => $jumlahRitase,
                        'total_kg_terjual'  => $totalKgTerjual,
                        'gaji_pokok'        => $gajiPokok,
                        'premi_ritase'      => $premiRitase,
                        'insentif_kg'       => $insentifKg,
                        'potongan_kasbon'   => $kasbon,
                        'total_gaji_bersih' => $bersih,
                        'created_by'        => auth()->id(),
                    ]);
                } else {
                    Payroll::create([
                        'kode_payroll'      => Payroll::generateKode($periode),
                        'user_id'           => $emp->id,
                        'periode_bulan'     => $periode,
                        'tanggal_generate'  => now()->toDateString(),
                        'hari_hadir'        => $hariHadir,
                        'jumlah_ritase'     => $jumlahRitase,
                        'total_kg_terjual'  => $totalKgTerjual,
                        'gaji_pokok'        => $gajiPokok,
                        'premi_ritase'      => $premiRitase,
                        'insentif_kg'       => $insentifKg,
                        'potongan_kasbon'   => $kasbon,
                        'total_gaji_bersih' => $bersih,
                        'status'            => 'Draft',
                        'created_by'        => auth()->id(),
                    ]);
                }
                $generatedCount++;
            }
        });

        return redirect()->route('hrm.payroll', ['periode' => $periode])
            ->with('success', "Berhasil menghitung & men-generate {$generatedCount} slip gaji periode {$periode}!");
    }

    public function bayarPayroll(Payroll $payroll)
    {
        if ($payroll->status === 'Dibayarkan') {
            return back()->withErrors(['payroll' => 'Slip gaji ini sudah dibayarkan.']);
        }

        DB::transaction(function () use ($payroll) {
            $payroll->update(['status' => 'Dibayarkan']);

            // Kurangi saldo kasbon karyawan jika ada potongan
            if ((float) $payroll->potongan_kasbon > 0 && $payroll->user) {
                $payroll->user->kasbon_karyawan = max(0, round((float) $payroll->user->kasbon_karyawan - (float) $payroll->potongan_kasbon, 2));
                $payroll->user->save();
            }

            // Posting otomatis ke Jurnal Keuangan (Beban Gaji / Payroll)
            JurnalKeuangan::record(
                'Keluar',
                'Beban Gaji (Payroll)',
                (float) $payroll->total_gaji_bersih,
                "Pembayaran gaji {$payroll->user?->name} periode {$payroll->periode_bulan} ({$payroll->kode_payroll})",
                $payroll->kode_payroll
            );
        });

        return back()->with('success', "Gaji {$payroll->user?->name} berhasil dibayarkan & dicatat ke Jurnal Keuangan!");
    }

    public function slipGajiPdf(Payroll $payroll)
    {
        $payroll->load(['user.role', 'creator']);
        $dompdf = new Dompdf();
        $html = view('hrm.slip-gaji', compact('payroll'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"Slip-Gaji-{$payroll->kode_payroll}.pdf\"",
        ]);
    }
}
