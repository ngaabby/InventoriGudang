<div class="modal fade" tabindex="-1" role="dialog" id="modal_tambah_customer">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pelanggan / Warung</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form>
          <div class="modal-body">
            <div class="form-group">
                <label>Nama Warung / Pelanggan *</label>
                <input type="text" class="form-control" id="customer">
                <div class="alert alert-danger mt-2 d-none" id="alert-customer"></div>
            </div>
            <div class="form-group">
                <label>Kategori Pelanggan</label>
                <select class="form-control" id="kategori_pelanggan">
                    <option value="Warung Sembako">Warung Sembako</option>
                    <option value="Pedagang Pasar">Pedagang Pasar Tradisional</option>
                    <option value="Pedagang Sayur Keliling">Pedagang Sayur Keliling</option>
                    <option value="Rumah Tangga">Konsumen Rumah Tangga</option>
                </select>
            </div>
            <div class="form-group">
                <label>Alamat Perkampungan (Desa / Kecamatan)</label>
                <input type="text" class="form-control" id="alamat_perkampungan" placeholder="Desa Simalingkar, Kec. Pancur Batu">
            </div>
            <div class="form-group">
                <label>Nomor Telepon *</label>
                <input type="text" class="form-control" id="nomor_telepon">
                <div class="alert alert-danger mt-2 d-none" id="alert-nomor_telepon"></div>
            </div>
            <div class="form-group">
                <label>Limit Piutang / Kredit Kasbon (Rp)</label>
                <input type="number" step="50000" min="0" class="form-control" id="limit_piutang" value="1000000">
            </div>
          </div>
          <div class="modal-footer bg-whitesmoke br">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-primary" id="store">Simpan</button>
          </div>
        </form>
      </div>
    </div>
</div>
