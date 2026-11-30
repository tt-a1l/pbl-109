<?php
require '../config/koneksi.php';
require_once __DIR__ . '/../admin/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

function hitung(mysqli $k, string $sql): int
{
    $r = mysqli_query($k, $sql);
    return $r ? (int) (mysqli_fetch_row($r)[0] ?? 0) : 0;
}

$total = hitung($koneksi, "SELECT COUNT(*) FROM tbl_barang");
$tersedia = hitung($koneksi, "SELECT COUNT(*) FROM tbl_barang WHERE statusbarang = 'Tersedia'");
$pengguna = hitung($koneksi, "SELECT COUNT(*) FROM tbl_users");
$tidak = $total - $tersedia;

$per_kategori = array_fill_keys(KATEGORI_BARANG, 0);
$q = mysqli_query($koneksi, "SELECT kategori, COUNT(*) AS n FROM tbl_barang GROUP BY kategori");
while ($q && ($r = mysqli_fetch_assoc($q))) {
    $per_kategori[$r['kategori']] = (int) $r['n'];
}
$maks = max(1, max($per_kategori));

$terbaru = mysqli_query($koneksi, "SELECT * FROM tbl_barang ORDER BY id_barang DESC LIMIT 5");

layout_open('Dashboard Admin', 'admin', 'dashboard');
?>

<div class="page-head">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Pantau katalog barang dan aktivitas berbagi di ReUsePoli.</p>
    </div>
    <a href="admin_barang.php" class="btn btn-amber"><?= icon('box', 18) ?> Kelola Barang</a>
</div>

<?php if (($_GET['status'] ?? '') === 'ok'): ?>
    <div class="alert alert-success"><?= icon('check', 18) ?>Perubahan berhasil disimpan.</div>
<?php endif; ?>

<div class="stat-row">
    <div class="stat-card"><span class="stat-ico"><?= icon('box', 22) ?></span>
        <div><strong><?= $total ?></strong><span>Total barang</span></div>
    </div>
    <div class="stat-card"><span class="stat-ico"><?= icon('check', 22) ?></span>
        <div><strong><?= $tersedia ?></strong><span>Tersedia</span></div>
    </div>
    <div class="stat-card"><span class="stat-ico grey"><?= icon('clock', 22) ?></span>
        <div><strong><?= $tidak ?></strong><span>Tidak tersedia</span></div>
    </div>
    <div class="stat-card"><span class="stat-ico blue"><?= icon('users', 22) ?></span>
        <div><strong><?= $pengguna ?></strong><span>Pengguna</span></div>
    </div>
</div>

<div class="quick-links">
    <a href="admin_barang.php" class="quick"><span class="stat-ico"><?= icon('box', 22) ?></span>
        <div><b>Kelola Barang</b><span>Cari, ubah status, atau hapus barang</span></div>
    </a>
    <a href="data_pengguna.php" class="quick"><span class="stat-ico"><?= icon('users', 22) ?></span>
        <div><b>Data Civitas</b><span>Lihat akun yang terdaftar</span></div>
    </a>
</div>

<div class="admin-grid">
    <section class="panel">
        <h2>Barang per kategori</h2>
        <div class="bars">
            <?php foreach ($per_kategori as $kat => $n): ?>
                <div class="bar-row">
                    <span><?= e($kat) ?></span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?= round($n / $maks * 100) ?>%"></div>
                    </div>
                    <b><?= $n ?></b>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel">
        <h2>Barang terbaru</h2>
        <?php if ($terbaru && mysqli_num_rows($terbaru) > 0): ?>
            <div class="row-list" style="gap:10px">
                <?php while ($b = mysqli_fetch_assoc($terbaru)):
                    $f = url_foto($b['foto']); ?>
                    <div class="cell-item" style="justify-content:space-between">
                        <div class="cell-item" style="min-width:0">
                            <span class="row-thumb"><?php if ($f): ?><img src="<?= e($f) ?>"
                                        alt=""><?php else: ?><?= icon('image', 20) ?><?php endif; ?></span>
                            <div><b><?= e($b['namabarang']) ?></b><small><?= e($b['pemilik']) ?> ·
                                    <?= e($b['kategori']) ?></small></div>
                        </div>
                        <span class="badge <?= kelas_status($b['statusbarang']) ?>"><i
                                class="dot"></i><?= e($b['statusbarang']) ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color:var(--muted)">Belum ada barang yang diposting.</p>
        <?php endif; ?>
    </section>
</div>

<?php layout_close(); ?>