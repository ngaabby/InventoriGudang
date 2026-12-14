<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6777ef">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>Mobile Sales PWA — {{ $storeInfo['nama'] }}</title>
    <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Roboto, sans-serif; padding-bottom: 85px; }
        .mobile-shell { max-width: 540px; margin: 0 auto; }
        .top-bar { background: linear-gradient(135deg, #4b5fd4, #6777ef); color: #fff; padding: 14px 16px; border-radius: 0 0 18px 18px; box-shadow: 0 4px 12px rgba(103,119,239,0.28); }
        .big-btn { padding: 14px 18px; font-size: 16px; font-weight: 700; border-radius: 12px; }
        .card-erp { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 14px; }
        .status-pill { font-size: 12px; padding: 5px 10px; border-radius: 20px; font-weight: 600; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; border-top: 1px solid #e3e6f0; z-index: 1000; }
        .bottom-nav .nav-inner { max-width: 540px; margin: 0 auto; display: flex; }
        .bottom-nav button { flex: 1; border: none; background: transparent; padding: 10px 4px; font-size: 12px; color: #6c757d; font-weight: 600; }
        .bottom-nav button.active { color: #4b5fd4; border-top: 3px solid #4b5fd4; }
        .bottom-nav button i { display: block; font-size: 18px; margin-bottom: 2px; }
        /* Thermal Receipt 58mm Styling */
        .thermal-receipt { font-family: 'Courier New', monospace; width: 260px; margin: 0 auto; padding: 12px; background: #fff; border: 1px dashed #333; font-size: 12px; line-height: 1.4; }
        .thermal-receipt hr { border-top: 1px dashed #000; margin: 6px 0; }
        @media print {
            body * { visibility: hidden; }
            #receiptPrintArea, #receiptPrintArea * { visibility: visible; }
            #receiptPrintArea { position: fixed; top: 0; left: 0; width: 58mm; border: none !important; }
        }
    </style>
</head>
<body>
<div class="mobile-shell">
    <!-- Top Header -->
    <div class="top-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 font-weight-bold"><i class="fas fa-truck"></i> {{ $storeInfo['nama'] }}</h5>
                <small>{{ auth()->user()->name }} &bull; Mobile Sales PWA</small>
            </div>
            <div class="text-right">
                <span id="netBadge" class="status-pill bg-success text-white"><i class="fas fa-wifi"></i> ONLINE</span>
                <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-light ml-1" title="Kembali ke Web ERP"><i class="fas fa-home"></i></a>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2 pt-2" style="border-top: 1px solid rgba(255,255,255,0.2)">
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="toggleOfflineSim">
                <label class="custom-control-label small" for="toggleOfflineSim">Simulasi Mode Offline (IndexedDB)</label>
            </div>
            <button id="btnSyncNow" class="btn btn-sm btn-warning font-weight-bold">
                <i class="fas fa-sync-alt"></i> Sync (<span id="pendingCount">0</span>)
            </button>
        </div>
    </div>

    <div class="p-3">
        <!-- TAB 1: INPUT PENJUALAN -->
        <div id="tab-jual" class="tab-pane-mobile">
            <div class="card card-erp">
                <div class="card-body">
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-cash-register"></i> Catat Penjualan Keliling (Offline-First)</h6>

                    <div id="alertCreditBlock" class="alert alert-danger d-none font-weight-bold"></div>

                    <div class="form-group">
                        <label class="font-weight-bold">1. Muatan Armada Aktif</label>
                        <select id="m_dispatch_id" class="form-control form-control-lg"></select>
                        <small id="m_cargo_info" class="text-info font-weight-bold d-block mt-1"></small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">2. Pelanggan / Warung</label>
                        <select id="m_customer_id" class="form-control form-control-lg"></select>
                        <small id="m_credit_info" class="d-block mt-1"></small>
                    </div>

                    <div class="row">
                        <div class="col-6 form-group">
                            <label class="font-weight-bold">Berat (kg)</label>
                            <input type="number" step="0.01" min="0.01" id="m_berat" class="form-control form-control-lg" placeholder="0.00">
                        </div>
                        <div class="col-6 form-group">
                            <label class="font-weight-bold">Harga / Kg (Rp)</label>
                            <input type="number" step="500" min="1" id="m_harga" class="form-control form-control-lg" placeholder="36000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Tipe Pembayaran</label>
                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                            <label class="btn btn-outline-success btn-lg active w-50 font-weight-bold" id="lblTunai">
                                <input type="radio" name="m_tipe_bayar" value="Tunai" checked> <i class="fas fa-money-bill-wave"></i> TUNAI
                            </label>
                            <label class="btn btn-outline-warning btn-lg w-50 font-weight-bold" id="lblTempo">
                                <input type="radio" name="m_tipe_bayar" value="Tempo"> <i class="fas fa-book"></i> KASBON
                            </label>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded text-center mb-3 border">
                        <small class="text-muted text-uppercase font-weight-bold">Total Tagihan</small>
                        <h3 class="mb-0 text-primary font-weight-bold" id="m_subtotal_text">Rp 0</h3>
                    </div>

                    <button type="button" id="btnSimpanJual" class="btn btn-primary btn-block big-btn shadow-sm">
                        <i class="fas fa-check-circle"></i> SIMPAN & CETAK STRUK
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 2: CICILAN KASBON -->
        <div id="tab-cicilan" class="tab-pane-mobile d-none">
            <div class="card card-erp">
                <div class="card-body">
                    <h6 class="font-weight-bold text-warning mb-3"><i class="fas fa-hand-holding-usd"></i> Tagih Cicilan Kasbon Warung</h6>
                    <div class="form-group">
                        <label class="font-weight-bold">Pilih Pelanggan Berpiutang</label>
                        <select id="c_customer_id" class="form-control form-control-lg"></select>
                        <small id="c_saldo_info" class="text-danger font-weight-bold d-block mt-1"></small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nominal Cicilan Diterima (Rp)</label>
                        <input type="number" step="1000" min="1000" id="c_nominal" class="form-control form-control-lg" placeholder="100000">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan</label>
                        <input type="text" id="c_keterangan" class="form-control" placeholder="Cicilan kasbon di rute">
                    </div>
                    <button type="button" id="btnSimpanCicilan" class="btn btn-warning btn-block big-btn text-dark">
                        <i class="fas fa-save"></i> CATAT PEMBAYARAN CICILAN
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 3: MUATAN & VERIFIKASI -->
        <div id="tab-muatan" class="tab-pane-mobile d-none">
            <div id="listMuatanContainer"></div>
        </div>

        <!-- TAB 4: RIWAYAT & ANTREAN OFFLINE -->
        <div id="tab-riwayat" class="tab-pane-mobile d-none">
            <div class="card card-erp">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="font-weight-bold mb-0"><i class="fas fa-history"></i> Riwayat & Antrean Offline</h6>
                        <span class="badge badge-info" id="badgeBluetoothStatus">Printer: Siap</span>
                    </div>
                    <div id="riwayatList"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Ergonomic Nav -->
<div class="bottom-nav">
    <div class="nav-inner">
        <button class="active" data-tab="tab-jual"><i class="fas fa-shopping-basket"></i>Jual</button>
        <button data-tab="tab-cicilan"><i class="fas fa-wallet"></i>Kasbon</button>
        <button data-tab="tab-muatan"><i class="fas fa-truck"></i>Muatan</button>
        <button data-tab="tab-riwayat"><i class="fas fa-receipt"></i>Riwayat</button>
    </div>
</div>

<!-- Modal Struk Bluetooth Thermal 58mm -->
<div class="modal fade" id="modalStruk" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="fas fa-print"></i> Struk Thermal 58mm (Bluetooth / Print)</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body bg-light">
                <div id="receiptPrintArea" class="thermal-receipt"></div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnBluetoothPrint" class="btn btn-info"><i class="fab fa-bluetooth-b"></i> Cetak Bluetooth</button>
                <button type="button" onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Struk</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
<script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
// ==================== PWA SERVICE WORKER ====================
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}

// ==================== INITIAL SERVER PAYLOAD (NO HPP/MARGIN) ====================
const STORE_INFO = @json($storeInfo);
const DRIVER_NAME = @json(auth()->user()->name);
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

let state = {
    dispatches: @json($activeDispatches),
    customers: @json($customers),
    recentSales: @json($recentSales),
    simulatedOffline: false,
    lastReceiptText: ''
};

// ==================== INDEXEDDB OFFLINE-FIRST ENGINE ====================
const DB_NAME = 'ErickTobingOfflineDB';
const DB_VERSION = 1;
let idb = null;

function openIDB() {
    return new Promise((resolve, reject) => {
        const req = indexedDB.open(DB_NAME, DB_VERSION);
        req.onupgradeneeded = (e) => {
            const db = e.target.result;
            if (!db.objectStoreNames.contains('pending_sales')) {
                db.createObjectStore('pending_sales', { keyPath: 'client_uuid' });
            }
            if (!db.objectStoreNames.contains('pending_cicilan')) {
                db.createObjectStore('pending_cicilan', { keyPath: 'client_uuid' });
            }
            if (!db.objectStoreNames.contains('cache')) {
                db.createObjectStore('cache', { keyPath: 'key' });
            }
        };
        req.onsuccess = (e) => { idb = e.target.result; resolve(idb); };
        req.onerror = (e) => reject(e);
    });
}

function idbPut(store, value) {
    return new Promise((resolve, reject) => {
        const tx = idb.transaction(store, 'readwrite');
        tx.objectStore(store).put(value);
        tx.oncomplete = () => resolve();
        tx.onerror = (e) => reject(e);
    });
}

function idbGetAll(store) {
    return new Promise((resolve, reject) => {
        const tx = idb.transaction(store, 'readonly');
        const req = tx.objectStore(store).getAll();
        req.onsuccess = () => resolve(req.result || []);
        req.onerror = (e) => reject(e);
    });
}

function idbDelete(store, key) {
    return new Promise((resolve, reject) => {
        const tx = idb.transaction(store, 'readwrite');
        tx.objectStore(store).delete(key);
        tx.oncomplete = () => resolve();
        tx.onerror = (e) => reject(e);
    });
}

function isOnline() {
    return navigator.onLine && !state.simulatedOffline;
}

function generateUUID() {
    return 'off-' + Date.now() + '-' + Math.random().toString(36).substring(2, 10);
}

function rp(num) {
    return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
}

// ==================== UI RENDERERS ====================
function updateNetworkBadge() {
    const badge = $('#netBadge');
    if (isOnline()) {
        badge.removeClass('bg-danger').addClass('bg-success').html('<i class="fas fa-wifi"></i> ONLINE');
    } else {
        badge.removeClass('bg-success').addClass('bg-danger').html('<i class="fas fa-plane"></i> OFFLINE');
    }
}

async function refreshPendingBadge() {
    const pSales = await idbGetAll('pending_sales');
    const pCic = await idbGetAll('pending_cicilan');
    $('#pendingCount').text(pSales.length + pCic.length);
}

function renderDropdowns() {
    const dSel = $('#m_dispatch_id').empty();
    if (state.dispatches.length === 0) {
        dSel.append('<option value="">Belum ada muatan aktif hari ini</option>');
    } else {
        state.dispatches.forEach(d => {
            dSel.append(`<option value="${d.id}">${d.kode_dispatch} — ${d.nama_barang} (Sisa ${d.sisa_muatan_kg.toFixed(2)} kg)</option>`);
        });
    }

    const cSel = $('#m_customer_id').empty();
    const cicSel = $('#c_customer_id').empty();
    state.customers.forEach(c => {
        const blocked = c.saldo_piutang >= c.limit_piutang ? ' [LIMIT PENUH]' : '';
        cSel.append(`<option value="${c.id}">${c.nama} (${c.alamat})${blocked}</option>`);
        if (c.saldo_piutang > 0) {
            cicSel.append(`<option value="${c.id}">${c.nama} — Piutang: ${rp(c.saldo_piutang)}</option>`);
        }
    });
    if (cicSel.children().length === 0) {
        cicSel.append('<option value="">Tidak ada pelanggan berpiutang</option>');
    }

    onDispatchChange();
    onCustomerChange();
    onCicilanCustomerChange();
    renderMuatanTab();
}

function onDispatchChange() {
    const id = parseInt($('#m_dispatch_id').val());
    const d = state.dispatches.find(x => x.id === id);
    if (d) {
        $('#m_harga').val(d.harga_jual_rencana);
        $('#m_cargo_info').text(`Armada ${d.plat_nomor} | Rute: ${d.rute_wilayah} | Sisa Muatan: ${d.sisa_muatan_kg.toFixed(2)} kg`);
    } else {
        $('#m_cargo_info').text('Hubungi Warehouse Officer untuk check-out muatan pagi.');
    }
    calcSubtotal();
}

function onCustomerChange() {
    const id = parseInt($('#m_customer_id').val());
    const c = state.customers.find(x => x.id === id);
    if (c) {
        const sisaLimit = Math.max(0, c.limit_piutang - c.saldo_piutang);
        const cls = sisaLimit <= 0 ? 'text-danger font-weight-bold' : 'text-muted';
        $('#m_credit_info').attr('class', 'd-block mt-1 ' + cls)
            .text(`Piutang: ${rp(c.saldo_piutang)} / Limit: ${rp(c.limit_piutang)} (Sisa Limit: ${rp(sisaLimit)})`);
    }
    calcSubtotal();
}

function onCicilanCustomerChange() {
    const id = parseInt($('#c_customer_id').val());
    const c = state.customers.find(x => x.id === id);
    if (c) {
        $('#c_saldo_info').text(`Total Kasbon Aktif: ${rp(c.saldo_piutang)}`);
        $('#c_nominal').attr('max', c.saldo_piutang);
    } else {
        $('#c_saldo_info').text('');
    }
}

function calcSubtotal() {
    const berat = parseFloat($('#m_berat').val()) || 0;
    const harga = parseFloat($('#m_harga').val()) || 0;
    const sub = berat * harga;
    $('#m_subtotal_text').text(rp(sub));

    // Real-time State Event 2 Credit Limit Check
    const tipe = $('input[name="m_tipe_bayar"]:checked').val();
    const cust = state.customers.find(x => x.id === parseInt($('#m_customer_id').val()));
    const alertEl = $('#alertCreditBlock');
    if (tipe === 'Tempo' && cust && (cust.saldo_piutang >= cust.limit_piutang || (cust.saldo_piutang + sub) > cust.limit_piutang)) {
        alertEl.removeClass('d-none').html(
            `<i class="fas fa-ban"></i> BLOKIR LIMIT KASBON: Piutang ${cust.nama} (${rp(cust.saldo_piutang)}) + transaksi (${rp(sub)}) melampaui limit (${rp(cust.limit_piutang)}). Gunakan pembayaran TUNAI!`
        );
        $('#btnSimpanJual').prop('disabled', true);
    } else {
        alertEl.addClass('d-none').html('');
        $('#btnSimpanJual').prop('disabled', false);
    }
}

function renderMuatanTab() {
    const cont = $('#listMuatanContainer').empty();
    if (state.dispatches.length === 0) {
        cont.html('<div class="alert alert-info">Tidak ada alokasi muatan aktif hari ini.</div>');
        return;
    }
    state.dispatches.forEach(d => {
        const verifBtn = !d.verifikasi_driver
            ? `<button class="btn btn-success btn-block mt-2 font-weight-bold btn-verif-mobile" data-id="${d.id}"><i class="fas fa-check-double"></i> Verifikasi Terima Muatan</button>`
            : `<span class="badge badge-success"><i class="fas fa-check"></i> Muatan Terverifikasi</span>`;
        cont.append(`
            <div class="card card-erp">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>${d.kode_dispatch}</strong>
                        <span class="badge badge-dark">${d.plat_nomor}</span>
                    </div>
                    <h6 class="text-primary mt-1 mb-1">${d.nama_barang}</h6>
                    <small class="text-muted d-block mb-2"><i class="fas fa-map-marker-alt"></i> ${d.rute_wilayah}</small>
                    <div class="row text-center bg-light rounded p-2 mb-2">
                        <div class="col-4"><small>Muat Pagi</small><br><strong>${d.berat_dimuat_kg.toFixed(2)} kg</strong></div>
                        <div class="col-4"><small>Terjual</small><br><strong class="text-success">${d.total_terjual_kg.toFixed(2)} kg</strong></div>
                        <div class="col-4"><small>Sisa Truk</small><br><strong class="text-primary">${d.sisa_muatan_kg.toFixed(2)} kg</strong></div>
                    </div>
                    ${verifBtn}
                </div>
            </div>
        `);
    });
}

async function renderRiwayatTab() {
    const pending = await idbGetAll('pending_sales');
    const cont = $('#riwayatList').empty();

    const combined = [
        ...pending.map(p => ({
            kode_penjualan: 'OFFLINE-' + p.client_uuid.slice(-5).toUpperCase(),
            tanggal: new Date(p.tanggal_transaksi).toLocaleString('id-ID'),
            pelanggan: p.customer_nama,
            komoditas: p.barang_nama,
            berat_kg: p.berat_terjual_kg,
            harga_per_kg: p.harga_jual_per_kg,
            subtotal: p.subtotal,
            tipe_bayar: p.tipe_bayar,
            synced: false
        })),
        ...state.recentSales
    ];

    if (combined.length === 0) {
        cont.html('<p class="text-muted text-center my-3">Belum ada transaksi penjualan.</p>');
        return;
    }

    combined.forEach((s, i) => {
        cont.append(`
            <div class="border-bottom py-2 d-flex justify-content-between align-items-center">
                <div>
                    <strong>${s.pelanggan}</strong>
                    <span class="badge badge-${s.tipe_bayar === 'Tunai' ? 'success' : 'warning'}">${s.tipe_bayar}</span>
                    ${s.synced ? '<span class="badge badge-light border">Synced</span>' : '<span class="badge badge-danger">Antrean Offline</span>'}
                    <div class="small text-muted">${s.komoditas} &bull; ${Number(s.berat_kg).toFixed(2)} kg x ${rp(s.harga_per_kg)}</div>
                    <div class="small text-muted">${s.kode_penjualan} &bull; ${s.tanggal}</div>
                </div>
                <div class="text-right">
                    <strong class="d-block text-primary">${rp(s.subtotal)}</strong>
                    <button class="btn btn-sm btn-outline-secondary mt-1" onclick='showReceipt(${JSON.stringify(s)})'><i class="fas fa-print"></i></button>
                </div>
            </div>
        `);
    });
}

// ==================== STRUK THERMAL 58MM & WEB BLUETOOTH ====================
function showReceipt(trx) {
    const html = `
        <div class="text-center font-weight-bold">${STORE_INFO.nama}</div>
        <div class="text-center" style="font-size:10px">${STORE_INFO.alamat}<br>Telp: ${STORE_INFO.telp}</div>
        <hr>
        <div>No   : ${trx.kode_penjualan}</div>
        <div>Tgl  : ${trx.tanggal}</div>
        <div>Sales: ${DRIVER_NAME}</div>
        <div>Pemb : ${trx.pelanggan}</div>
        <hr>
        <div><strong>${trx.komoditas}</strong></div>
        <div class="d-flex justify-content-between">
            <span>${Number(trx.berat_kg).toFixed(2)} kg x ${Math.round(trx.harga_per_kg).toLocaleString('id-ID')}</span>
            <strong>${Math.round(trx.subtotal).toLocaleString('id-ID')}</strong>
        </div>
        <hr>
        <div class="d-flex justify-content-between font-weight-bold">
            <span>TOTAL (${trx.tipe_bayar.toUpperCase()})</span>
            <span>${rp(trx.subtotal)}</span>
        </div>
        <hr>
        <div class="text-center" style="font-size:10px">Terima kasih telah berbelanja!<br>Barang segar langsung dari gudang</div>
    `;
    state.lastReceiptText =
        `${STORE_INFO.nama}\n${STORE_INFO.alamat}\n------------------------\n` +
        `No: ${trx.kode_penjualan}\nTgl: ${trx.tanggal}\nPembeli: ${trx.pelanggan}\n` +
        `------------------------\n${trx.komoditas}\n` +
        `${Number(trx.berat_kg).toFixed(2)} kg x ${Math.round(trx.harga_per_kg)} = ${rp(trx.subtotal)}\n` +
        `BAYAR: ${trx.tipe_bayar.toUpperCase()}\n------------------------\nTerima Kasih!\n\n\n`;

    $('#receiptPrintArea').html(html);
    $('#modalStruk').modal('show');
}

$('#btnBluetoothPrint').on('click', async function() {
    if (!navigator.bluetooth) {
        Swal.fire('Info Bluetooth', 'Browser desktop ini tidak mendukung Web Bluetooth. Gunakan tombol "Print Struk" untuk cetak thermal 58mm atau buka via Chrome Android.', 'info');
        return;
    }
    try {
        const device = await navigator.bluetooth.requestDevice({
            acceptAllDevices: true,
            optionalServices: ['000018f0-0000-1000-8000-00805f9b34fb']
        });
        const server = await device.gatt.connect();
        const service = await server.getPrimaryService('000018f0-0000-1000-8000-00805f9b34fb');
        const char = await service.getCharacteristic('00002af1-0000-1000-8000-00805f9b34fb');
        const encoder = new TextEncoder();
        await char.writeValue(encoder.encode(state.lastReceiptText));
        $('#badgeBluetoothStatus').text('Printer: ' + device.name);
        Swal.fire('Tercetak!', 'Struk berhasil dikirim ke Bluetooth Thermal Printer.', 'success');
    } catch (err) {
        Swal.fire('Bluetooth Thermal', 'Printer tidak tersambung (' + err.message + '). Anda dapat menggunakan tombol Print Struk.', 'warning');
    }
});

// ==================== SAVE TRANSACTION (OFFLINE-FIRST) ====================
$('#btnSimpanJual').on('click', async function() {
    const dispatchId = parseInt($('#m_dispatch_id').val());
    const customerId = parseInt($('#m_customer_id').val());
    const berat = parseFloat($('#m_berat').val());
    const harga = parseFloat($('#m_harga').val());
    const tipeBayar = $('input[name="m_tipe_bayar"]:checked').val();

    const dispatch = state.dispatches.find(d => d.id === dispatchId);
    const customer = state.customers.find(c => c.id === customerId);

    if (!dispatch || !customer || !berat || berat <= 0 || !harga || harga <= 0) {
        Swal.fire('Data Belum Lengkap', 'Pastikan muatan, pelanggan, berat (kg), dan harga sudah diisi benar.', 'warning');
        return;
    }
    if (berat > dispatch.sisa_muatan_kg + 0.01) {
        Swal.fire('Muatan Tidak Cukup', `Sisa muatan di truk hanya ${dispatch.sisa_muatan_kg.toFixed(2)} kg.`, 'error');
        return;
    }
    const subtotal = Math.round(berat * harga);
    if (tipeBayar === 'Tempo' && (customer.saldo_piutang >= customer.limit_piutang || customer.saldo_piutang + subtotal > customer.limit_piutang)) {
        Swal.fire('Transaksi Tempo Diblokir', 'Piutang pelanggan melebihi batas kredit!', 'error');
        return;
    }

    const payload = {
        client_uuid: generateUUID(),
        pengeluaran_gudang_id: dispatchId,
        customer_id: customerId,
        customer_nama: customer.nama,
        barang_nama: dispatch.nama_barang,
        berat_terjual_kg: Number(berat.toFixed(2)),
        harga_jual_per_kg: harga,
        subtotal: subtotal,
        tipe_bayar: tipeBayar,
        tanggal_transaksi: new Date().toISOString(),
        synced_from_offline: !isOnline()
    };

    // 1. Always save locally to IndexedDB first (< 50ms Offline-First Guarantee!)
    await idbPut('pending_sales', payload);

    // 2. Optimistically update local cargo & customer credit
    dispatch.total_terjual_kg = Number((dispatch.total_terjual_kg + berat).toFixed(2));
    dispatch.sisa_muatan_kg = Math.max(0, Number((dispatch.sisa_muatan_kg - berat).toFixed(2)));
    if (tipeBayar === 'Tempo') {
        customer.saldo_piutang += subtotal;
    }
    await idbPut('cache', { key: 'state_snapshot', dispatches: state.dispatches, customers: state.customers });

    $('#m_berat').val('');
    renderDropdowns();
    await refreshPendingBadge();
    await renderRiwayatTab();

    let kodeStruk = 'OFF-' + payload.client_uuid.slice(-6).toUpperCase();

    // 3. If online, auto-sync immediately!
    if (isOnline()) {
        const res = await syncPendingData(true);
        if (res && res.synced_sales && res.synced_sales.length > 0) {
            const match = res.synced_sales.find(s => s.client_uuid === payload.client_uuid);
            if (match) kodeStruk = match.kode_penjualan;
        }
    } else {
        Swal.fire({ icon: 'info', title: 'Tersimpan Offline (IndexedDB)', text: 'Transaksi aman di perangkat & akan otomatis sinkron saat sinyal kembali.', timer: 2200, showConfirmButton: false });
    }

    showReceipt({
        kode_penjualan: kodeStruk,
        tanggal: new Date().toLocaleString('id-ID'),
        pelanggan: customer.nama,
        komoditas: dispatch.nama_barang,
        berat_kg: berat,
        harga_per_kg: harga,
        subtotal: subtotal,
        tipe_bayar: tipeBayar
    });
});

$('#btnSimpanCicilan').on('click', async function() {
    const customerId = parseInt($('#c_customer_id').val());
    const nominal = parseFloat($('#c_nominal').val());
    const ket = $('#c_keterangan').val();
    const customer = state.customers.find(c => c.id === customerId);
    const activeDispatch = state.dispatches[0] || null;

    if (!customer || !nominal || nominal <= 0) {
        Swal.fire('Lengkapi Data', 'Pilih pelanggan dan masukkan nominal cicilan.', 'warning');
        return;
    }

    const cicPayload = {
        client_uuid: generateUUID(),
        customer_id: customerId,
        pengeluaran_gudang_id: activeDispatch ? activeDispatch.id : null,
        nominal_bayar: nominal,
        tanggal_bayar: new Date().toISOString(),
        keterangan: ket || 'Cicilan kasbon lapangan'
    };

    await idbPut('pending_cicilan', cicPayload);
    customer.saldo_piutang = Math.max(0, customer.saldo_piutang - nominal);
    $('#c_nominal').val('');
    $('#c_keterangan').val('');
    renderDropdowns();
    await refreshPendingBadge();

    if (isOnline()) {
        await syncPendingData(false);
    } else {
        Swal.fire('Cicilan Tersimpan Offline', 'Pembayaran cicilan disimpan di IndexedDB & akan disinkronkan otomatis.', 'info');
    }
});

// ==================== AUTO-SYNC ENGINE ====================
async function syncPendingData(silent = false) {
    if (!isOnline()) {
        if (!silent) Swal.fire('Sedang Offline', 'Matikan mode offline atau hubungkan internet untuk sinkronisasi.', 'warning');
        return null;
    }

    const sales = await idbGetAll('pending_sales');
    const cicilans = await idbGetAll('pending_cicilan');
    if (sales.length === 0 && cicilans.length === 0) {
        if (!silent) Swal.fire('Sudah Sinkron', 'Tidak ada antrean data offline.', 'success');
        return null;
    }

    try {
        const resp = await fetch('/api/mobile/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ sales, cicilans })
        });
        const data = await resp.json();

        for (const s of (data.synced_sales || [])) {
            const orig = sales.find(x => x.client_uuid === s.client_uuid);
            if (orig) {
                state.recentSales.unshift({
                    kode_penjualan: s.kode_penjualan,
                    tanggal: new Date(orig.tanggal_transaksi).toLocaleString('id-ID'),
                    pelanggan: orig.customer_nama,
                    komoditas: orig.barang_nama,
                    berat_kg: orig.berat_terjual_kg,
                    harga_per_kg: orig.harga_jual_per_kg,
                    subtotal: orig.subtotal,
                    tipe_bayar: orig.tipe_bayar,
                    synced: true
                });
            }
            await idbDelete('pending_sales', s.client_uuid);
        }
        for (const c of (data.synced_cicilans || [])) {
            await idbDelete('pending_cicilan', c.client_uuid);
        }

        // Refresh latest server truth
        const boot = await fetch('/api/mobile/bootstrap', { headers: { 'Accept': 'application/json' } });
        if (boot.ok) {
            const fresh = await boot.json();
            state.dispatches = fresh.dispatches;
            state.customers = fresh.customers;
        }

        await refreshPendingBadge();
        renderDropdowns();
        await renderRiwayatTab();

        if ((data.rejected_sales || []).length > 0) {
            Swal.fire('Sebagian Ditolak Server', data.rejected_sales.map(r => r.reason).join('\n'), 'error');
        } else if (!silent) {
            Swal.fire('Sinkronisasi Sukses!', `${(data.synced_sales || []).length} penjualan & ${(data.synced_cicilans || []).length} cicilan tersinkron tanpa konflik.`, 'success');
        }
        return data;
    } catch (e) {
        if (!silent) Swal.fire('Gagal Sinkronisasi', 'Koneksi server terputus. Data tetap aman di IndexedDB.', 'warning');
        return null;
    }
}

// ==================== EVENTS ====================
$(document).ready(async function() {
    await openIDB();
    await idbPut('cache', { key: 'state_snapshot', dispatches: state.dispatches, customers: state.customers });
    updateNetworkBadge();
    renderDropdowns();
    await refreshPendingBadge();
    await renderRiwayatTab();

    $('#m_dispatch_id').on('change', onDispatchChange);
    $('#m_customer_id').on('change', onCustomerChange);
    $('#c_customer_id').on('change', onCicilanCustomerChange);
    $('#m_berat, #m_harga').on('input', calcSubtotal);
    $('input[name="m_tipe_bayar"]').on('change', calcSubtotal);

    $('#toggleOfflineSim').on('change', function() {
        state.simulatedOffline = $(this).is(':checked');
        updateNetworkBadge();
        if (isOnline()) syncPendingData(false);
    });

    $('#btnSyncNow').on('click', () => syncPendingData(false));

    window.addEventListener('online', () => { updateNetworkBadge(); syncPendingData(false); });
    window.addEventListener('offline', () => { updateNetworkBadge(); });

    $('.bottom-nav button').on('click', function() {
        $('.bottom-nav button').removeClass('active');
        $(this).addClass('active');
        $('.tab-pane-mobile').addClass('d-none');
        $('#' + $(this).data('tab')).removeClass('d-none');
        if ($(this).data('tab') === 'tab-riwayat') renderRiwayatTab();
    });

    $(document).on('click', '.btn-verif-mobile', async function() {
        const id = $(this).data('id');
        const resp = await fetch(`/dispatch/${id}/verifikasi`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        if (resp.ok) {
            const d = state.dispatches.find(x => x.id === id);
            if (d) { d.verifikasi_driver = true; d.status = 'Berjalan'; }
            renderMuatanTab();
            Swal.fire('Terverifikasi!', 'Handover muatan pagi telah dikonfirmasi.', 'success');
        }
    });
});
</script>
</body>
</html>
