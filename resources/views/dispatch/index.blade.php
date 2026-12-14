@extends('layouts.app')

@section('content')
<div class="section-header">
    <h1>Handover / Dispatch Muatan Armada (Check-Out Pagi & Check-In Sore)</h1>
    <div class="ml-auto">
        @if(!auth()->user()->hasRole('driver'))
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalDispatch">
            <i class="fas fa-truck-loading"></i> Check-Out Muatan Pagi
        </button>
        @endif
        <a href="{{ route('mobile-sales.index') }}" class="btn btn-success ml-1">
            <i class="fas fa-mobile-alt"></i> Aplikasi Mobile Sales
        </a>
    </div>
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

<div class="card">
    <div class="card-header">
        <h4>Daftar Alokasi Muatan & Neraca Massa Harian (Berat Muat = Terjual + Sisa Kembali + Susut Jalan)</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="table_dispatch">
                <thead>
                    <tr>
                        <th>Kode / Tgl Muat</th>
                        <th>Armada & Driver</th>
                        <th>Rute Wilayah</th>
                        <th>Batch FIFO & Komoditas</th>
                        <th>Neraca Muatan (kg)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dispatches as $d)
                    @php
                        $terjual = $d->total_terjual_kg;
                        $toleransiMax = $d->toleransi_susut_maks_kg;
                        $overToleransi = $d->susut_jalan_kg > $toleransiMax;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $d->kode_dispatch }}</strong><br>
                            <small class="text-muted">{{ $d->tgl_muat->format('d/m/Y H:i') }}</small>
                        </td>
                        <td>
                            <span class="badge badge-dark">{{ $d->armada?->plat_nomor }}</span><br>
                            <small>{{ $d->driver?->name }}</small>
                        </td>
                        <td>{{ $d->rute_wilayah }}</td>
                        <td>
                            <strong>{{ $d->barang?->nama_barang }}</strong><br>
                            <span class="badge badge-info">{{ $d->batchStok?->kode_batch }}</span>
                            <small class="d-block">Harga Jual: Rp {{ number_format($d->harga_jual_rencana, 0, ',', '.') }}/kg</small>
                        </td>
                        <td>
                            <div>Muat Pagi: <strong>{{ number_format($d->berat_dimuat_kg, 2) }} kg</strong></div>
                            <div>Terjual: <strong class="text-success">{{ number_format($terjual, 2) }} kg</strong></div>
                            @if($d->sisa_kembali_kg !== null)
                                <div>Sisa Kembali: <strong>{{ number_format($d->sisa_kembali_kg, 2) }} kg</strong></div>
                                <div>
                                    Susut Jalan:
                                    <span class="badge badge-{{ $overToleransi ? 'danger' : 'light border' }}">
                                        {{ number_format($d->susut_jalan_kg, 2) }} kg
                                        (Max: {{ number_format($toleransiMax, 2) }} kg)
                                    </span>
                                </div>
                            @else
                                <div>Sisa Di Truk: <span class="text-primary">{{ number_format($d->sisa_muatan_berjalan_kg, 2) }} kg</span></div>
                            @endif
                        </td>
                        <td>
                            @if($d->status === 'Menunggu Verifikasi')
                                <span class="badge badge-warning">Menunggu Verifikasi Driver</span>
                            @elseif($d->status === 'Berjalan')
                                <span class="badge badge-primary">Berjalan di Rute</span>
                            @elseif($d->status === 'Selesai Check-In')
                                <span class="badge badge-info">Selesai Check-In (Siap Setor)</span>
                            @else
                                <span class="badge badge-success">Direkonsiliasi</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('dispatch.surat-jalan', $d->id) }}" target="_blank" class="btn btn-sm btn-secondary mb-1" title="Cetak Surat Jalan PDF">
                                <i class="fas fa-file-pdf"></i> SJ
                            </a>
                            @if($d->status === 'Menunggu Verifikasi')
                                <form action="{{ route('dispatch.verifikasi', $d->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success mb-1"><i class="fas fa-check-double"></i> Verifikasi Muatan</button>
                                </form>
                            @endif
                            @if(in_array($d->status, ['Berjalan', 'Menunggu Verifikasi']) && !auth()->user()->hasRole('driver'))
                                <button class="btn btn-sm btn-info mb-1 btn-checkin"
                                    data-id="{{ $d->id }}"
                                    data-kode="{{ $d->kode_dispatch }}"
                                    data-muat="{{ $d->berat_dimuat_kg }}"
                                    data-terjual="{{ $terjual }}"
                                    data-toleransi="{{ $toleransiMax }}"
                                    data-toggle="modal" data-target="#modalCheckIn">
                                    <i class="fas fa-sign-in-alt"></i> Check-In Sore
                                </button>
                            @endif
                            @if($d->status === 'Selesai Check-In' && in_array(auth()->user()?->role?->role, ['superadmin', 'finance']))
                                <a href="{{ route('setoran-kas.index') }}" class="btn btn-sm btn-warning mb-1">
                                    <i class="fas fa-cash-register"></i> Rekonsiliasi
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Check-Out Pagi -->
<div class="modal fade" id="modalDispatch" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('dispatch.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-truck-loading"></i> Check-Out Muatan Pagi (FIFO Handover)</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tanggal & Jam Muat <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="tgl_muat" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Rute Wilayah Perkampungan (Desa/Kec.) <span class="text-danger">*</span></label>
                            <input type="text" name="rute_wilayah" class="form-control" required placeholder="Contoh: Desa Namo Rambe & Sibiru-biru">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Pilih Armada <span class="text-danger">*</span></label>
                            <select name="armada_id" class="form-control" required>
                                <option value="">-- Pilih Armada --</option>
                                @foreach($armadas as $a)
                                    <option value="{{ $a->id }}">{{ $a->plat_nomor }} ({{ str_replace('_', ' ', $a->jenis_kendaraan) }} — Maks {{ number_format($a->kapasitas_kg, 0) }} kg) [{{ $a->status }}]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Driver / Sales Lapangan <span class="text-danger">*</span></label>
                            <select name="driver_id" class="form-control" required>
                                <option value="">-- Pilih Driver --</option>
                                @foreach($drivers as $dr)
                                    <option value="{{ $dr->id }}">{{ $dr->name }} ({{ $dr->kode_pegawai ?? $dr->no_hp }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pilih Batch Stok (Urutan Prioritas FIFO — Terlama di Atas) <span class="text-danger">*</span></label>
                        <select name="batch_stok_id" id="dispatch_batch_id" class="form-control" required>
                            <option value="">-- Pilih Batch FIFO --</option>
                            @foreach($batches as $idx => $b)
                                <option value="{{ $b->id }}"
                                    data-sisa="{{ $b->sisa_berat_kg }}"
                                    data-harga="{{ $b->barang?->harga_jual_default ?? 35000 }}">
                                    [FIFO #{{ $idx+1 }}] {{ $b->kode_batch }} — {{ $b->barang?->nama_barang }} (Grade {{ $b->grade }}) | Sisa: {{ number_format($b->sisa_berat_kg, 2) }} kg | Umur: {{ $b->umur_hari }} hari {{ $b->is_warning_susut ? '⚠️ PRIORITAS SUSUT' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Berat Dimuat (kg) — Presisi 0.01 kg <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="berat_dimuat_kg" id="dispatch_berat" class="form-control" required placeholder="100.00">
                            <small class="text-muted" id="dispatch_sisa_info"></small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Harga Jual Rencana / Kg (Rp) <span class="text-danger">*</span></label>
                            <input type="number" step="500" min="1" name="harga_jual_rencana" id="dispatch_harga" class="form-control" required placeholder="36000">
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan Handover</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Proses Handover & Cetak Surat Jalan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Check-In Sore -->
<div class="modal fade" id="modalCheckIn" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="formCheckIn" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Check-In Sisa Muatan Sore Hari</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border">
                        Dispatch: <strong id="ci_kode"></strong><br>
                        Muat Pagi: <strong id="ci_muat"></strong> kg | Terjual Lapangan: <strong id="ci_terjual" class="text-success"></strong> kg<br>
                        Batas Toleransi Susut Jalan: <strong id="ci_toleransi" class="text-warning"></strong> kg
                    </div>
                    <div class="form-group">
                        <label>Berat Sisa Muatan Kembali ke Gudang (kg) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="sisa_kembali_kg" id="ci_sisa" class="form-control" required>
                        <small id="ci_susut_preview" class="font-weight-bold d-block mt-1"></small>
                    </div>
                    <div class="form-group">
                        <label>Konsumsi BBM Rute (Liter)</label>
                        <input type="number" step="0.1" min="0" name="bbm_liter" class="form-control" placeholder="12.5">
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan Kondisi Sisa Muatan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan Check-In & Hitung Susut Jalan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#table_dispatch').DataTable({ order: [] });

    $('#dispatch_batch_id').on('change', function() {
        let opt = $(this).find(':selected');
        let sisa = opt.data('sisa');
        let harga = opt.data('harga');
        if (sisa !== undefined) {
            $('#dispatch_berat').attr('max', sisa);
            $('#dispatch_sisa_info').text('Maksimal sesuai sisa batch: ' + parseFloat(sisa).toFixed(2) + ' kg');
            $('#dispatch_harga').val(harga);
        }
    });

    let ciMuat = 0, ciTerjual = 0, ciTol = 0;
    $('.btn-checkin').on('click', function() {
        let id = $(this).data('id');
        ciMuat = parseFloat($(this).data('muat')) || 0;
        ciTerjual = parseFloat($(this).data('terjual')) || 0;
        ciTol = parseFloat($(this).data('toleransi')) || 0;
        let maxSisa = Math.max(0, ciMuat - ciTerjual);

        $('#formCheckIn').attr('action', '/dispatch/' + id + '/check-in');
        $('#ci_kode').text($(this).data('kode'));
        $('#ci_muat').text(ciMuat.toFixed(2));
        $('#ci_terjual').text(ciTerjual.toFixed(2));
        $('#ci_toleransi').text(ciTol.toFixed(2));
        $('#ci_sisa').attr('max', maxSisa.toFixed(2)).val(maxSisa.toFixed(2)).trigger('input');
    });

    $('#ci_sisa').on('input', function() {
        let sisa = parseFloat($(this).val()) || 0;
        let susut = Math.max(0, ciMuat - ciTerjual - sisa);
        let msg = 'Susut Jalan Terhitung: ' + susut.toFixed(2) + ' kg ';
        if (susut > ciTol) {
            $('#ci_susut_preview').removeClass('text-success').addClass('text-danger').text(msg + '(MELEBIHI TOLERANSI!)');
        } else {
            $('#ci_susut_preview').removeClass('text-danger').addClass('text-success').text(msg + '(Dalam batas toleransi)');
        }
    });
});
</script>
@endpush
