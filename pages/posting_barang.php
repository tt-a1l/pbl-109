<?php
require '../config/koneksi.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

layout_open('Bagikan Barang', 'user', 'barang', 'narrow');
?>

<nav class="crumbs"><a href="beranda.php"><?= icon('back', 16) ?> Kembali ke Beranda</a></nav>

<div class="form-card">
    <h1>Bagikan Barang</h1>
    <p class="sub">Isi informasi barang layak pakai yang ingin kamu bagikan. Barang akan langsung tampil di katalog
        dengan status <b>Tersedia</b>.</p>

    <form action="proses_posting.php" method="POST" enctype="multipart/form-data">

        <p class="form-section-label">Informasi barang</p>

        <div class="form-group">
            <label for="namabarang">Nama Barang</label>
            <input type="text" id="namabarang" name="namabarang" placeholder="Contoh: Buku Pemrograman Python" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach (KATEGORI_BARANG as $k): ?>
                        <option value="<?= e($k) ?>"><?= e($k) ?></option><?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="kondisibarang">Kondisi Barang</label>
                <select id="kondisibarang" name="kondisibarang" required>
                    <option value="">Pilih kondisi</option>
                    <?php foreach (KONDISI_BARANG as $k): ?>
                        <option value="<?= e($k) ?>"><?= e($k) ?></option><?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="alert alert-info" style="margin-top:-4px"><?= icon('info', 18) ?>
            <span><b>Sangat Baik</b>: hampir seperti baru · <b>Baik</b>: berfungsi penuh, sedikit tanda pemakaian ·
                <b>Layak Pakai</b>: masih berfungsi, tanda pemakaian terlihat.</span>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Barang</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required
                placeholder="Jelaskan kondisi, ukuran, kelengkapan, atau kekurangan barang agar calon pengguna tahu persis."></textarea>
        </div>

        <p class="form-section-label">Foto</p>

        <div class="form-group">
            <label for="foto">Foto Barang</label>
            <input type="file" id="foto" name="foto" accept="image/*" data-preview="foto-preview" required>
            <p class="form-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 15 MB. Gunakan foto yang jelas.</p>
            <div class="photo-preview"><img id="foto-preview" src="" alt="Pratinjau foto"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-amber"><?= icon('upload', 18) ?> Bagikan Barang</button>
            <a href="beranda.php" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php layout_close(); ?>