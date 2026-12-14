<div class="modal fade" tabindex="-1" role="dialog" id="modal_edit_supplier">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Supplier</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form>
          <div class="modal-body">
            <input type="hidden" id="supplier_id">
            <div class="form-group">
                <label>Nama Supplier / Petani *</label>
                <input type="text" class="form-control" id="edit_supplier">
            </div>
            <div class="form-group">
                <label>Kategori Supplier</label>
                <select class="form-control" id="edit_kategori">
                    <option value="Pasar_Induk">Pasar Induk</option>
                    <option value="Petani">Petani Lokal</option>
                    <option value="Tengkulak">Tengkulak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Lokasi / Alamat</label>
                <input type="text" class="form-control" id="edit_lokasi">
            </div>
            <div class="form-group">
                <label>Nomor Telepon *</label>
                <input type="text" class="form-control" id="edit_nomor_telepon">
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
