<h3>Produk</h3>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<a href="<?= site_url('produk/tambah') ?>" class="btn btn-primary mb-3">Tambah</a>

<div class="table-responsive">
<table class="table table-bordered bg-body">
    <tr><th>Gambar</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Kondisi</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?php if ($r->produk_gambar): ?><img src="<?= base_url('assets/uploads/'.$r->produk_gambar) ?>" width="60" alt=""><?php endif; ?></td>
        <td><?= html_escape($r->produk_kode) ?></td>
        <td><?= html_escape($r->produk_name) ?></td>
        <td><?= html_escape($r->kategori_name) ?></td>
        <td>Rp <?= number_format($r->produk_harga, 0, ',', '.') ?></td>
        <td><?= $r->produk_stok ?></td>
        <td><?= $r->produk_kondisi ?></td>
        <td><?= $r->produk_status ? 'Aktif' : 'Nonaktif' ?></td>
        <td>
            <a href="<?= site_url('produk/edit/'.$r->produk_id) ?>" class="btn btn-warning btn-sm">Edit</a>
            <?= form_open('produk/hapus/'.$r->produk_id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Hapus produk ini?')")) ?>
                <button class="btn btn-danger btn-sm">Hapus</button>
            <?= form_close() ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>