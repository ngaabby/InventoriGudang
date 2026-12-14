<div class="modal fade" tabindex="-1" role="dialog" id="modal_tambah_supplier">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Supplier</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form>
          <div class="modal-body">
            <div class="form-group">
                <label>Nama Supplier / Petani *</label>
                <input type="text" class="form-control" name="supplier" id="supplier">
                <div class="alert alert-danger mt-2 d-none" id="alert-supplier"></div>
            </div>
            <div class="form-group">
                <label>Kategori Supplier</label>
                <select class="form-control" name="kategori" id="kategori">
                    <option value="Pasar_Induk">Pasar Induk</option>
                    <option value="Petani">Petani Lokal</option>
                    <option value="Tengkulak">Tengkulak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Lokasi / Alamat</label>
                <input type="text" class="form-control" name="lokasi" id="lokasi" placeholder="Contoh: Pasar Induk Lau Cih / Berastagi">
            </div>
            <div class="form-group">
                <label>Nomor Telepon *</label>
                <input type="text" class="form-control" name="nomor_telepon" id="nomor_telepon">
                <div class="alert alert-danger mt-2 d-none" id="alert-nomor_telepon"></div>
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
