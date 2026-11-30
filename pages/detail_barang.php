<?php
require '../config/koneksi.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

// ambil ID barang dari URL
$id_barang = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_barang <= 0) {
    header('Location: beranda.php');
    exit;
}

// ambil detail barang dan kontak pemilik
$query = mysqli_query(
    $koneksi,
    "SELECT tbl_barang.*, tbl_users.nohp
     FROM tbl_barang
     LEFT JOIN tbl_users
        ON tbl_barang.pemilik = tbl_users.namalengkap
     WHERE tbl_barang.id_barang = $id_barang
     LIMIT 1"
);

$barang = mysqli_fetch_assoc($query);

if (!$barang) {
    header('Location: beranda.php');
    exit;
}

$namaLogin = nama_pengguna_login($koneksi);
$milikku = $namaLogin !== '' && $namaLogin === $barang['pemilik'];
$tersedia = $barang['statusbarang'] === 'Tersedia';
$foto = url_foto($barang['foto'] ?? '');

// barang serupa (kategori sama, tersedia, selain barang ini)
$serupa = [];
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM tbl_barang
     WHERE kategori = ? AND id_barang <> ? AND statusbarang = 'Tersedia'
     ORDER BY id_barang DESC LIMIT 4"
);
mysqli_stmt_bind_param($stmt, 'si', $barang['kategori'], $id_barang);
mysqli_stmt_execute($stmt);
$rs = mysqli_stmt_get_result($stmt);
while ($r = mysqli_fetch_assoc($rs)) {
    $serupa[] = $r;
}

layout_open($barang['namabarang'], 'user', 'beranda');
?>

<nav class="crumbs" aria-label="Breadcrumb">
    <a href="beranda.php">Beranda</a> <span>/</span>
    <a href="beranda.php?kategori=<?= urlencode($barang['kategori']) ?>#katalog"><?= e($barang['kategori']) ?></a>
    <span>/</span>
    <span><?= e($barang['namabarang']) ?></span>
</nav>

<div class="detail">

    <!-- FOTO -->
    <div class="detail-photo <?= $tersedia ? '' : 'is-unavailable' ?>">
        <?php if ($foto): ?>
            <img src="<?= e($foto) ?>" alt="<?= e($barang['namabarang']) ?>">
        <?php else: ?>
            <div class="media-empty" style="height:100%"><?= icon('image', 48) ?>Foto belum tersedia</div>
        <?php endif; ?>
    </div>

    <!-- INFORMASI -->
    <div class="detail-main">
        <span class="eyebrow"
            style="color:var(--g600);margin-bottom:0"><?= icon(ikon_kategori($barang['kategori']), 16) ?>
            <?= e($barang['kategori']) ?></span>
        <h1><?= e($barang['namabarang']) ?></h1>

        <div class="detail-badges">
            <span class="badge <?= kelas_status($barang['statusbarang']) ?>"><i
                    class="dot"></i><?= e($barang['statusbarang']) ?></span>
            <span class="badge <?= kelas_kondisi($barang['kondisibarang']) ?>">Kondisi:
                <?= e($barang['kondisibarang']) ?></span>
        </div>

        <section class="panel">
            <h2>Informasi Barang</h2>
            <div class="facts">
                <div class="fact">
                    <span>Kategori</span><b><?= icon(ikon_kategori($barang['kategori']), 16) ?><?= e($barang['kategori']) ?></b>
                </div>
                <div class="fact"><span>Kondisi</span><b><?= e($barang['kondisibarang']) ?></b></div>
                <div class="fact"><span>Status ketersediaan</span><b><?= e($barang['statusbarang']) ?></b></div>
                <div class="fact"><span>Diberikan oleh</span><b><?= e($barang['pemilik']) ?></b></div>
            </div>
            <div class="kondisi-note"><?= icon('info', 18) ?><span><b><?= e($barang['kondisibarang']) ?>:</b>
                    <?= e(arti_kondisi($barang['kondisibarang'])) ?></span></div>
        </section>

        <section class="panel">
            <h2>Deskripsi</h2>
            <p class="desc">
                <?= !empty($barang['deskripsi'])
                    ? nl2br(e($barang['deskripsi']))
                    : '<em>Tidak ada deskripsi.</em>' ?>
            </p>
        </section>

        <section class="panel">
            <h2>Pemilik Barang</h2>
            <div class="owner-card">
                <span class="avatar"><?= e(inisial($barang['pemilik'])) ?></span>
                <div class="meta">
                    <b><?= e($barang['pemilik']) ?></b>
                    <span><?= icon('phone', 14) ?>
                        <?= !empty($barang['nohp']) ? e($barang['nohp']) : '<em>Kontak belum tersedia</em>' ?>
                    </span>
                </div>
            </div>
        </section>

        <!-- AKSI BARANG -->
        <?php if ($milikku): ?>
            <div class="cta-box muted">
                <h2>Ini barang yang kamu bagikan</h2>
                <p>Kelola informasi dan status ketersediaannya dari halaman Barang Saya.</p>
                <a href="edit_barang.php?id=<?= (int) $barang['id_barang'] ?>"
                    class="btn btn-green btn-block"><?= icon('pen', 16) ?> Edit Barang</a>
            </div>
        <?php elseif (!$tersedia): ?>
            <div class="cta-box muted">
                <h2>Barang ini sedang tidak tersedia</h2>
                <p>Sedang dipakai atau sudah diambil. Cari barang serupa di bawah atau kembali ke katalog.</p>
                <a href="beranda.php?kategori=<?= urlencode($barang['kategori']) ?>#katalog"
                    class="btn btn-green btn-block">Lihat barang lain</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($serupa): ?>
    <section style="margin-top:46px">
        <div class="section-head">
            <div>
                <h2>Barang Serupa</h2>
                <p>Lainnya di kategori <?= e($barang['kategori']) ?></p>
            </div>
        </div>
        <div class="item-grid">
            <?php foreach ($serupa as $s): ?>        <?= kartu_barang($s, $namaLogin) ?>    <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php layout_close();
