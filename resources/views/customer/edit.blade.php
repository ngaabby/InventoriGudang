<div class="modal fade" tabindex="-1" role="dialog" id="modal_edit_customer">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Pelanggan & Limit Piutang</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form>
          <div class="modal-body">
            <input type="hidden" id="customer_id">
            <div class="form-group">
                <label>Nama Warung / Pelanggan *</label>
                <input type="text" class="form-control" id="edit_customer">
            </div>
            <div class="form-group">
                <label>Kategori Pelanggan</label>
                <select class="form-control" id="edit_kategori_pelanggan">
                    <option value="Warung Sembako">Warung Sembako</option>
                    <option value="Pedagang Pasar">Pedagang Pasar Tradisional</option>
                    <option value="Pedagang Sayur Keliling">Pedagang Sayur Keliling</option>
                    <option value="Rumah Tangga">Konsumen Rumah Tangga</option>
                </select>
            </div>
            <div class="form-group">
                <label>Alamat Perkampungan (Desa / Kecamatan)</label>
                <input type="text" class="form-control" id="edit_alamat_perkampungan">
            </div>
            <div class="form-group">
                <label>Nomor Telepon *</label>
                <input type="text" class="form-control" id="edit_nomor_telepon">
            </div>
            <div class="form-group">
                <label>Limit Piutang / Kredit Kasbon (Rp)</label>
                <input type="number" step="50000" min="0" class="form-control" id="edit_limit_piutang">
            </div>
          </div>
          <div class="modal-footer bg-whitesmoke br">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-primary" id="update">Update</button>
          </div>
        </form>
      </div>
    </div>
</div>
