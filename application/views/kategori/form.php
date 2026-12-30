<h3><?= $row ? 'Edit' : 'Tambah' ?> Kategori</h3>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

<?= form_open(uri_string()) ?>
    <div class="mb-3">
        <label class="form-label">Nama kategori</label>
        <input type="text" name="kategori_name" class="form-control" maxlength="50" required
               value="<?= set_value('kategori_name', $row ? $row->kategori_name : '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" name="kategori_keterangan" class="form-control" maxlength="255"
               value="<?= set_value('kategori_keterangan', $row ? $row->kategori_keterangan : '') ?>">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">Batal</a>
<?= form_close() ?>