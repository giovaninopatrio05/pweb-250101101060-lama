<h3>Kategori</h3>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>

<a href="<?= site_url('kategori/tambah') ?>" class="btn btn-primary mb-3">Tambah</a>

<table class="table table-bordered bg-body">
    <tr><th>No</th><th>Nama</th><th>Keterangan</th><th>Aksi</th></tr>
    <?php foreach ($rows as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= html_escape($r->kategori_name) ?></td>
            <td><?= html_escape($r->kategori_keterangan) ?></td>
            <td>
                <a href="<?= site_url('kategori/edit/'.$r->kategori_id) ?>" class="btn btn-warning btn-sm">Edit</a>
                <?= form_open('kategori/hapus/'.$r->kategori_id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Hapus kategori ini?')")) ?>
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                <?= form_close() ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>