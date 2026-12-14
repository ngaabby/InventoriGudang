@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Penggajian & Kalkulasi Insentif (Payroll — Tutup Buku Tgl 28)</h1>
    <div class="ml-auto">
        <form action="{{ route('hrm.payroll.generate') }}" method="POST" class="form-inline">
            @csrf
            <input type="month" name="periode_bulan" class="form-control mr-2" value="{{ $periode }}" required>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-calculator"></i> Generate Payroll Bulan Ini
            </button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary"><i class="fas fa-users"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Slip Gaji ({{ $periode }})</h4></div>
                <div class="card-body">{{ $summary['jumlah_slip'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-award"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Premi & Insentif</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_premi'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-money-check-alt"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Beban Gaji Bersih</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_gaji'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-check-double"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Sudah Dibayarkan</h4></div>
                <div class="card-body">{{ $summary['sudah_dibayar'] }} / {{ $summary['jumlah_slip'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Daftar Slip Gaji — Formula: Gaji Pokok + Premi Ritase + Insentif Kg - Potongan Kasbon</h4>
        <div class="card-header-action">
            <form method="GET" class="form-inline">
                <input type="month" name="periode" class="form-control form-control-sm mr-2" value="{{ $periode }}">
                <button class="btn btn-sm btn-secondary">Tampilkan</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_payroll">
                <thead>
                    <tr>
                        <th>Kode Slip</th>
                        <th>Pegawai & Peran</th>
                        <th>Hadir / Ritase / Kg</th>
                        <th>Gaji Pokok</th>
                        <th>Premi & Insentif</th>
                        <th>Pot. Kasbon</th>
                        <th>Gaji Bersih</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $pay)
                    <tr>
                        <td><strong>{{ $pay->kode_payroll }}</strong></td>
                        <td>
                            <strong>{{ $pay->user?->name }}</strong><br>
                            <small class="text-muted">{{ $pay->user?->role?->role }}</small>
                        </td>
                        <td>
                            <small>Hadir: {{ $pay->hari_hadir }} hr</small><br>
                            <small>Ritase: {{ $pay->jumlah_ritase }} rit | Jual: {{ number_format($pay->total_kg_terjual, 1) }} kg</small>
                        </td>
                        <td>Rp {{ number_format($pay->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="text-success">
                            Rit: Rp {{ number_format($pay->premi_ritase, 0, ',', '.') }}<br>
                            Kg: Rp {{ number_format($pay->insentif_kg, 0, ',', '.') }}
                        </td>
                        <td class="text-danger">- Rp {{ number_format($pay->potongan_kasbon, 0, ',', '.') }}</td>
                        <td class="font-weight-bold text-primary">Rp {{ number_format($pay->total_gaji_bersih, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $pay->status === 'Dibayarkan' ? 'success' : 'warning' }}">{{ $pay->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('hrm.payroll.slip', $pay->id) }}" target="_blank" class="btn btn-sm btn-secondary mb-1">
                                <i class="fas fa-file-pdf"></i> Slip
                            </a>
                            @if($pay->status === 'Draft')
                            <form action="{{ route('hrm.payroll.bayar', $pay->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bayarkan gaji ini dan posting ke Jurnal Keuangan?')">
                                @csrf
                                <button class="btn btn-sm btn-success mb-1"><i class="fas fa-check"></i> Bayar</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted">Belum ada payroll di-generate untuk periode {{ $periode }}. Klik tombol "Generate Payroll Bulan Ini" di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() { $('#table_payroll').DataTable({ order: [] }); });
</script>
@endpush
