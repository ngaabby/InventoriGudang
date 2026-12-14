@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Rekonsiliasi Setoran Kas Akhir Hari (End-of-Day Reconciliation)</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body"><button class="close" data-dismiss="alert"><span>&times;</span></button>{{ session('success') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning"><i class="fas fa-hourglass-half"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Menunggu Rekonsiliasi</h4></div>
                <div class="card-body">{{ $summary['pending_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success"><i class="fas fa-money-bill-wave"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total Uang Fisik Disetor</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_fisik'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info"><i class="fas fa-gas-pump"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Total OpEx Lapangan</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_opex'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-{{ $summary['total_selisih'] == 0 ? 'primary' : 'danger' }}"><i class="fas fa-balance-scale"></i></div>
            <div class="card-wrap">
                <div class="card-header"><h4>Akumulasi Selisih Kas</h4></div>
                <div class="card-body" style="font-size:15px">Rp {{ number_format($summary['total_selisih'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Dispatches Ready for Reconciliation -->
<div class="card border-warning">
    <div class="card-header">
        <h4><i class="fas fa-clipboard-check text-warning"></i> Armada Selesai Check-In — Siap Verifikasi Setoran Kas</h4>
    </div>
    <div class="card-body">
        @if($pendingDispatches->isEmpty())
            <p class="text-muted mb-0">Semua armada yang selesai check-in sore telah direkonsiliasi.</p>
        @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr>
                        <th>Kode Dispatch</th>
                        <th>Driver & Armada</th>
                        <th>Neraca Massa Muatan (kg)</th>
                        <th>Penjualan Tunai</th>
                        <th>Penjualan Tempo</th>
                        <th>Cicilan Piutang</th>
                        <th>Aksi Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingDispatches as $pd)
                    <tr>
                        <td><strong>{{ $pd->kode_dispatch }}</strong><br><small>{{ $pd->barang?->nama_barang }}</small></td>
                        <td>{{ $pd->driver?->name }}<br><span class="badge badge-dark">{{ $pd->armada?->plat_nomor }}</span></td>
                        <td>
                            Muat: <strong>{{ number_format($pd->berat_dimuat_kg, 2) }}</strong> =
                            Terjual {{ number_format($pd->calc_terjual, 2) }} +
                            Sisa {{ number_format($pd->sisa_kembali_kg, 2) }} +
                            Susut {{ number_format($pd->susut_jalan_kg, 2) }} kg
                        </td>
                        <td class="text-success font-weight-bold">Rp {{ number_format($pd->calc_tunai, 0, ',', '.') }}</td>
                        <td class="text-warning">Rp {{ number_format($pd->calc_tempo, 0, ',', '.') }}</td>
                        <td class="text-info">Rp {{ number_format($pd->calc_cicilan, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm btn-rekon"
                                data-id="{{ $pd->id }}"
                                data-kode="{{ $pd->kode_dispatch }}"
                                data-driver="{{ $pd->driver?->name }}"
                                data-tunai="{{ $pd->calc_tunai }}"
                                data-tempo="{{ $pd->calc_tempo }}"
                                data-cicilan="{{ $pd->calc_cicilan }}"
                                data-toggle="modal" data-target="#modalRekonsiliasi">
                                <i class="fas fa-cash-register"></i> Verifikasi Setoran
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<!-- Reconciled History -->
<div class="card">
    <div class="card-header"><h4>Riwayat Setoran Kas Terverifikasi (Variance Check)</h4></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_setoran">
                <thead>
                    <tr>
                        <th>Kode / Tgl</th>
                        <th>Dispatch & Driver</th>
                        <th>Tunai + Cicilan</th>
                        <th>OpEx Lapangan</th>
                        <th>Ekspektasi Setoran</th>
                        <th>Uang Fisik</th>
                        <th>Selisih</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($setorans as $s)
                    <tr>
                        <td><strong>{{ $s->kode_setoran }}</strong><br><small>{{ $s->tanggal_setoran->format('d/m/Y H:i') }}</small></td>
                        <td>{{ $s->dispatch?->kode_dispatch }}<br><small>{{ $s->driver?->name }}</small></td>
                        <td>
                            Tunai: Rp {{ number_format($s->total_penjualan_tunai, 0, ',', '.') }}<br>
                            <small class="text-info">Cicilan: Rp {{ number_format($s->total_cicilan_piutang, 0, ',', '.') }}</small>
                        </td>
                        <td class="text-danger">
                            Rp {{ number_format($s->total_biaya_opex, 0, ',', '.') }}<br>
                            <small class="text-muted">BBM: {{ number_format($s->biaya_bbm,0,',','.') }}, Retr: {{ number_format($s->biaya_retribusi,0,',','.') }}, Mkn: {{ number_format($s->biaya_uang_makan,0,',','.') }}</small>
                        </td>
                        <td><strong>Rp {{ number_format($s->ekspektasi_setoran, 0, ',', '.') }}</strong></td>
                        <td><strong>Rp {{ number_format($s->total_uang_fisik, 0, ',', '.') }}</strong></td>
                        <td class="font-weight-bold text-{{ $s->selisih == 0 ? 'success' : 'danger' }}">
                            Rp {{ number_format($s->selisih, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $s->status_verifikasi === 'Valid' ? 'success' : 'danger' }}">
                                {{ $s->status_verifikasi }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Verifikasi Setoran Kas -->
<div class="modal fade" id="modalRekonsiliasi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('setoran-kas.store') }}" method="POST">
            @csrf
            <input type="hidden" name="pengeluaran_gudang_id" id="r_dispatch_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-cash-register"></i> Verifikasi Setoran Kas & OpEx Lapangan</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border">
                        Dispatch: <strong id="r_kode"></strong> | Driver: <strong id="r_driver"></strong><br>
                        Penjualan Tunai: <strong id="r_tunai_text" class="text-success"></strong> |
                        Cicilan Piutang: <strong id="r_cicilan_text" class="text-info"></strong> |
                        Kasbon (Tempo): <strong id="r_tempo_text" class="text-warning"></strong>
                    </div>

                    <h6 class="text-muted">Rincian Biaya Operasional Lapangan (OpEx — Potong Setoran):</h6>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Biaya BBM (Rp)</label>
                            <input type="number" min="0" step="1000" name="biaya_bbm" id="r_bbm" class="form-control calc-rekon" value="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Retribusi Pasar (Rp)</label>
                            <input type="number" min="0" step="1000" name="biaya_retribusi" id="r_retribusi" class="form-control calc-rekon" value="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Uang Makan Supir (Rp)</label>
                            <input type="number" min="0" step="1000" name="biaya_uang_makan" id="r_makan" class="form-control calc-rekon" value="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Timbang Jalan (Rp)</label>
                            <input type="number" min="0" step="1000" name="biaya_timbang_jalan" id="r_timbang" class="form-control calc-rekon" value="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>OpEx Lainnya (Rp)</label>
                            <input type="number" min="0" step="1000" name="biaya_opex_lain" id="r_lain" class="form-control calc-rekon" value="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold text-primary">Total Uang Fisik Disetor (Rp) *</label>
                            <input type="number" min="0" step="100" name="total_uang_fisik" id="r_fisik" class="form-control form-control-lg border-primary calc-rekon" required>
                        </div>
                    </div>

                    <div class="alert alert-info mb-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <small>Total OpEx</small>
                                <h6 id="r_tot_opex" class="mb-0">Rp 0</h6>
                            </div>
                            <div class="col-4">
                                <small>Ekspektasi Setoran Kas</small>
                                <h6 id="r_ekspektasi" class="mb-0 font-weight-bold">Rp 0</h6>
                            </div>
                            <div class="col-4">
                                <small>Selisih (Variance Check)</small>
                                <h6 id="r_selisih" class="mb-0 font-weight-bold">Rp 0</h6>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Verifikasi Kasir</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan bukti nota BBM / alasan selisih jika ada..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle"></i> Sahkan Rekonsiliasi & Post Jurnal</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_setoran').DataTable({ order: [] });

    let rTunai = 0, rCicilan = 0;

    $('.btn-rekon').on('click', function() {
        rTunai = parseFloat($(this).data('tunai')) || 0;
        rCicilan = parseFloat($(this).data('cicilan')) || 0;
        let rTempo = parseFloat($(this).data('tempo')) || 0;

        $('#r_dispatch_id').val($(this).data('id'));
        $('#r_kode').text($(this).data('kode'));
        $('#r_driver').text($(this).data('driver'));
        $('#r_tunai_text').text('Rp ' + Math.round(rTunai).toLocaleString('id-ID'));
        $('#r_cicilan_text').text('Rp ' + Math.round(rCicilan).toLocaleString('id-ID'));
        $('#r_tempo_text').text('Rp ' + Math.round(rTempo).toLocaleString('id-ID'));
        $('#r_bbm, #r_retribusi, #r_makan, #r_timbang, #r_lain').val(0);
        $('#r_fisik').val(Math.round(rTunai + rCicilan));
        recalcRekon();
    });

    function recalcRekon() {
        let opex = (parseFloat($('#r_bbm').val()) || 0)
            + (parseFloat($('#r_retribusi').val()) || 0)
            + (parseFloat($('#r_makan').val()) || 0)
            + (parseFloat($('#r_timbang').val()) || 0)
            + (parseFloat($('#r_lain').val()) || 0);
        let eks = (rTunai + rCicilan) - opex;
        let fisik = parseFloat($('#r_fisik').val()) || 0;
        let sel = fisik - eks;

        $('#r_tot_opex').text('Rp ' + Math.round(opex).toLocaleString('id-ID'));
        $('#r_ekspektasi').text('Rp ' + Math.round(eks).toLocaleString('id-ID'));
        $('#r_selisih').text('Rp ' + Math.round(sel).toLocaleString('id-ID') + (Math.abs(sel) < 1 ? ' (VALID)' : ' (SELISIH)'));
    }

    $('.calc-rekon').on('input', recalcRekon);
});
</script>
@endpush
