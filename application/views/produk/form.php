<h3><?= $row ? 'Edit' : 'Tambah' ?> Produk</h3>

<?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<?= form_open_multipart(uri_string()) ?>
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select mb-3" required>
        <option value="">-- Pilih --</option>
        <?php $pilih = set_value('kategori_id', $row ? $row->kategori_id : ''); ?>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k->kategori_id ?>" <?= $pilih == $k->kategori_id ? 'selected' : '' ?>><?= html_escape($k->kategori_name) ?></option>
        <?php endforeach; ?>
    </select>

    <?php foreach (array('produk_kode' => array('Kode', 'text'), 'produk_name' => array('Nama', 'text'), 'produk_harga' => array('Harga', 'number'), 'produk_stok' => array('Stok', 'number')) as $f => $x): ?>
        <label class="form-label"><?= $x[0] ?></label>
        <input type="<?= $x[1] ?>" name="<?= $f ?>" class="form-control mb-3" min="0" required
               value="<?= set_value($f, $row ? $row->$f : '') ?>">
    <?php endforeach; ?>

    <label class="form-label">Kondisi</label>
    <?php $kondisi = set_value('produk_kondisi', $row ? $row->produk_kondisi : 'baru'); ?>
    <select name="produk_kondisi" class="form-select mb-3">
        <option value="baru" <?= $kondisi == 'baru' ? 'selected' : '' ?>>Baru</option>
        <option value="bekas" <?= $kondisi == 'bekas' ? 'selected' : '' ?>>Bekas</option>
    </select>

    <label class="form-label">Deskripsi</label>
    <textarea name="produk_deskripsi" class="form-control mb-3"><?= set_value('produk_deskripsi', $row ? $row->produk_deskripsi : '') ?></textarea>

    <label class="form-label">Gambar (jpg/png, maks 2 MB)</label>
    <input type="file" name="produk_gambar" class="form-control mb-3" accept=".jpg,.jpeg,.png">

    <?php $aktif = $this->input->method() === 'post' ? $this->input->post('produk_status') : ($row ? $row->produk_status : 1); ?>
    <div class="form-check mb-3">
        <input type="checkbox" name="produk_status" value="1" id="status" class="form-check-input" <?= $aktif ? 'checked' : '' ?>>
        <label for="status" class="form-check-label">Aktif</label>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Batal</a>
<?= form_close() ?>