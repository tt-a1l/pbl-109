<?php
require '../config/koneksi.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

$email = $_SESSION['user'];

$stmt_user = mysqli_prepare($koneksi, "SELECT namalengkap FROM tbl_users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_user, 's', $email);
mysqli_stmt_execute($stmt_user);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_user));
$pemilik = $user['namalengkap'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_barang WHERE pemilik = ? ORDER BY id_barang DESC");
mysqli_stmt_bind_param($stmt, 's', $pemilik);
mysqli_stmt_execute($stmt);
$query_barang = mysqli_stmt_get_result($stmt);

$daftar = [];
$n_tersedia = 0;
while ($r = mysqli_fetch_assoc($query_barang)) {
    $daftar[] = $r;
    if ($r['statusbarang'] === 'Tersedia')
        $n_tersedia++;
}
$total = count($daftar);

layout_open('Barang Saya', 'user', 'barang');
?>

<div class="page-head">
    <div>
        <h1>Barang Saya</h1>
        <p>Kelola barang yang kamu bagikan dan atur status ketersediaannya.</p>
    </div>
    <a href="posting_barang.php" class="btn btn-amber"><?= icon('plus', 18) ?> Bagikan Barang</a>
</div>

<?php if (($_GET['hapus'] ?? '') === 'sukses'): ?>
    <div class="alert alert-success"><?= icon('check', 18) ?>Barang berhasil dihapus.</div>
<?php elseif (($_GET['status'] ?? '') === 'ok'): ?>
    <div class="alert alert-success"><?= icon('check', 18) ?>Status ketersediaan berhasil diperbarui.</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-error"><?= icon('info', 18) ?>Aksi gagal diproses. Silakan coba lagi.</div>
<?php endif; ?>

<div class="stat-row">
    <div class="stat-card"><span class="stat-ico"><?= icon('box', 22) ?></span>
        <div><strong><?= $total ?></strong><span>Total barang</span></div>
    </div>
    <div class="stat-card"><span class="stat-ico"><?= icon('check', 22) ?></span>
        <div><strong><?= $n_tersedia ?></strong><span>Tersedia</span></div>
    </div>
    <div class="stat-card"><span class="stat-ico grey"><?= icon('clock', 22) ?></span>
        <div><strong><?= $total - $n_tersedia ?></strong><span>Tidak tersedia</span></div>
    </div>
</div>

<?php if ($total > 0): ?>
    <div class="row-list">
        <?php foreach ($daftar as $barang):
            $foto = url_foto($barang['foto']);
            $tersedia = $barang['statusbarang'] === 'Tersedia'; ?>
            <article class="row-card">
                <a class="row-thumb" href="detail_barang.php?id=<?= (int) $barang['id_barang'] ?>">
                    <?php if ($foto): ?><img src="<?= e($foto) ?>"
                            alt="<?= e($barang['namabarang']) ?>"><?php else: ?><?= icon('image', 30) ?><?php endif; ?>
                </a>

                <div class="row-info">
                    <h3><a href="detail_barang.php?id=<?= (int) $barang['id_barang'] ?>"><?= e($barang['namabarang']) ?></a>
                    </h3>
                    <div class="row-meta">
                        <span class="badge <?= kelas_status($barang['statusbarang']) ?>"><i
                                class="dot"></i><?= e($barang['statusbarang']) ?></span>
                        <span><?= icon(ikon_kategori($barang['kategori']), 14) ?>         <?= e($barang['kategori']) ?></span>
                        <span>· Kondisi <?= e($barang['kondisibarang']) ?></span>
                    </div>
                </div>

                <div class="row-actions">
                    <form action="ubah_status.php" method="POST">
                        <input type="hidden" name="id_barang" value="<?= (int) $barang['id_barang'] ?>">
                        <input type="hidden" name="status" value="<?= $tersedia ? 'Tidak Tersedia' : 'Tersedia' ?>">
                        <input type="hidden" name="kembali" value="barang_saya.php">
                        <button type="submit" class="btn btn-sm btn-block <?= $tersedia ? 'btn-outline' : 'btn-green' ?>">
                            <?= icon('refresh', 15) ?>         <?= $tersedia ? 'Tandai tidak tersedia' : 'Tandai tersedia' ?>
                        </button>
                    </form>
                    <a href="edit_barang.php?id=<?= (int) $barang['id_barang'] ?>"
                        class="btn btn-sm btn-outline"><?= icon('pen', 15) ?> Edit</a>
                    <form action="hapus_barang.php" method="POST"
                        data-confirm="Yakin ingin menghapus barang ini? Tindakan ini tidak bisa dibatalkan.">
                        <input type="hidden" name="id_barang" value="<?= (int) $barang['id_barang'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger btn-block"><?= icon('trash', 15) ?> Hapus</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty">
        <div class="empty-ico"><?= icon('gift', 32) ?></div>
        <h3>Belum ada barang yang kamu bagikan</h3>
        <p>Punya buku, alat tulis, atau perabot yang sudah tidak terpakai? Bagikan agar bermanfaat bagi civitas lain.</p>
        <a href="posting_barang.php" class="btn btn-amber"><?= icon('plus', 18) ?> Bagikan Barang Pertama</a>
    </div>
<?php endif; ?>

<?php layout_close(); ?>