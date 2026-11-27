<?php
require '../config/koneksi.php';
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

// ===== input pencarian & filter (dari URL) =====
$cari = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
$kondisi = trim($_GET['kondisi'] ?? '');
$status = $_GET['status'] ?? 'tersedia';

if (!in_array($status, ['tersedia', 'tidaktersedia', 'semua'], true)) {
    $status = 'tersedia';
}

if (!in_array($kategori, KATEGORI_BARANG, true))
    $kategori = '';
if (!in_array($kondisi, KONDISI_BARANG, true))
    $kondisi = '';

// ===== query katalog (default: hanya barang tersedia, seperti sebelumnya) =====
$sql = "SELECT * FROM tbl_barang WHERE 1=1";
$tipe = '';
$param = [];

if ($status === 'tersedia') {
    $sql .= " AND statusbarang = 'Tersedia'";
}
if ($status === 'tidaktersedia') {
    $sql .= " AND statusbarang = 'Tidak Tersedia'";
}
if ($cari !== '') {
    $sql .= " AND (namabarang LIKE ? OR kategori LIKE ? OR deskripsi LIKE ?)";
    $pola = "%{$cari}%";
    $tipe .= 'sss';
    array_push($param, $pola, $pola, $pola);
}
if ($kategori !== '') {
    $sql .= " AND kategori = ?";
    $tipe .= 's';
    $param[] = $kategori;
}
if ($kondisi !== '') {
    $sql .= " AND kondisibarang = ?";
    $tipe .= 's';
    $param[] = $kondisi;
}
$sql .= " ORDER BY (statusbarang = 'Tersedia') DESC, id_barang DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Gagal menyiapkan pencarian barang.");
}
if ($param) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);

// ===== ringkasan untuk hero & kategori (read-only) =====
$jumlah_per_kategori = [];
$total_tersedia = 0;
$q = mysqli_query($koneksi, "SELECT kategori, COUNT(*) AS n FROM tbl_barang WHERE statusbarang = 'Tersedia' GROUP BY kategori");
while ($q && ($r = mysqli_fetch_assoc($q))) {
    $jumlah_per_kategori[$r['kategori']] = (int) $r['n'];
    $total_tersedia += (int) $r['n'];
}
$total_semua = (int) (mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tbl_barang"))[0] ?? 0);
$total_pemilik = (int) (mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(DISTINCT pemilik) FROM tbl_barang"))[0] ?? 0);

$namaLogin = nama_pengguna_login($koneksi);

// helper URL yang mempertahankan filter lain
function url_filter(array $ubah): string
{
    global $cari, $kategori, $kondisi, $status;

    $q = array_merge([
        'cari' => $cari,
        'kategori' => $kategori,
        'kondisi' => $kondisi,
        'status' => $status
    ], $ubah);

    $q = array_filter($q, fn($v) => $v !== '');

    return 'beranda.php?' . http_build_query($q) . '#katalog';
}

$ada_filter = $cari !== '' || $kategori !== '' || $kondisi !== '' || $status === '';

layout_open('Beranda', 'user', 'beranda');
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="hero-grid">
        <div>
            <span class="eyebrow"><?= icon('leaf', 16) ?> Berbagi Barang Layak Pakai · Polibatam</span>
            <h1>Barang yang tak terpakai bisa jadi <em>berguna</em> bagi temanmu.</h1>
            <p class="lead">Temukan buku, alat tulis, elektronik, dan perabot layak pakai dari sesama civitas kampus,
                lalu ajukan penggunaannya. Gratis, tanpa jual-beli.</p>

            <form class="search-bar" action="beranda.php#katalog" method="GET" role="search">
                <?= icon('search', 20) ?>
                <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari buku, kalkulator, kursi…"
                    aria-label="Cari barang">
                <?php if ($kategori !== ''): ?><input type="hidden" name="kategori"
                        value="<?= e($kategori) ?>"><?php endif; ?>
                <?php if ($kondisi !== ''): ?><input type="hidden" name="kondisi"
                        value="<?= e($kondisi) ?>"><?php endif; ?>
                <?php if ($status === 'semua'): ?><input type="hidden" name="status" value="semua"><?php endif; ?>
                <button type="submit" class="btn btn-amber">Cari</button>
            </form>
        </div>

        <div class="hero-stats" aria-label="Ringkasan platform">
            <div class="stat-glass"><strong><?= $total_tersedia ?></strong><span>Barang tersedia</span></div>
            <div class="stat-glass"><strong><?= $total_pemilik ?></strong><span>Pemberi barang</span></div>
            <div class="stat-glass wide">
                <?= icon('shield', 30) ?>
                <span>Semua barang <b style="color:#fff">gratis diajukan</b>. Tidak ada harga, tidak ada
                    pembayaran.</span>
            </div>
        </div>
    </div>
</section>

<!-- ============ CARA KERJA ============ -->
<section class="steps" aria-label="Cara kerja ReUsePoli">
    <div class="steps-title">Cara kerja ReUsePoli</div>
    <div class="step"><span class="step-no">1</span>
        <div><b>Temukan barang</b><span>Cari berdasarkan kategori dan kondisi.</span></div>
    </div>
    <div class="step"><span class="step-no">2</span>
        <div><b>Ajukan penggunaan</b><span>Sampaikan keperluanmu ke pemilik barang.</span></div>
    </div>
    <div class="step"><span class="step-no">3</span>
        <div><b>Ambil &amp; gunakan</b><span>Sepakati waktu, lalu manfaatkan barangnya.</span></div>
    </div>
</section>

<!-- ============ KATEGORI ============ -->
<section id="katalog" aria-labelledby="judul-kategori">
    <div class="section-head">
        <div>
            <h2 id="judul-kategori">Jelajahi Kategori</h2>
            <p>Pilih kategori untuk mempersempit katalog.</p>
        </div>
    </div>

    <div class="cat-row">
        <a class="cat <?= $kategori === '' ? 'active' : '' ?>" href="<?= e(url_filter(['kategori' => ''])) ?>">
            <span class="cat-circle"><?= icon('layers', 28) ?></span>Semua<small><?= $total_tersedia ?> barang</small>
        </a>
        <?php foreach (KATEGORI_BARANG as $k): ?>
            <a class="cat <?= $kategori === $k ? 'active' : '' ?>" href="<?= e(url_filter(['kategori' => $k])) ?>">
                <span class="cat-circle"><?= icon(ikon_kategori($k), 28) ?></span><?= e($k) ?>
                <small><?= $jumlah_per_kategori[$k] ?? 0 ?> barang</small>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- ============ FILTER ============ -->
    <div class="filter-bar">
        <div class="filter-group">
            <span class="filter-label">Kondisi</span>
            <div class="seg">
                <a href="<?= e(url_filter(['kondisi' => ''])) ?>" class="<?= $kondisi === '' ? 'on' : '' ?>">Semua</a>
                <?php foreach (KONDISI_BARANG as $kd): ?>
                    <a href="<?= e(url_filter(['kondisi' => $kd])) ?>"
                        class="<?= $kondisi === $kd ? 'on' : '' ?>"><?= e($kd) ?></a>
                <?php endforeach; ?>
            </div>
        </div>


        <div class="filter-group">
            <span class="filter-label">Ketersediaan</span>
            <div class="seg">
                <a href="<?= e(url_filter(['status' => 'tersedia'])) ?>"
                    class="<?= $status === 'tersedia' ? 'on' : '' ?>">
                    Tersedia
                </a>

                <a href="<?= e(url_filter(['status' => 'tidaktersedia'])) ?>"
                    class="<?= $status === 'tidaktersedia' ? 'on' : '' ?>">
                    Tidak Tersedia
                </a>

                <a href="<?= e(url_filter(['status' => 'semua'])) ?>" class="<?= $status === 'semua' ? 'on' : '' ?>">
                    Semua
                </a>
            </div>
        </div>


        <?php if ($ada_filter): ?>
            <a href="beranda.php#katalog" class="reset-link"><?= icon('x', 14) ?> Reset</a>
        <?php endif; ?>

        <div class="filter-count" aria-live="polite">
            <strong><?= $jumlah ?></strong> barang
            <?php if ($cari !== ''): ?> untuk “<strong><?= e($cari) ?></strong>”<?php endif; ?>
        </div>
    </div>

    <!-- ============ KATALOG ============ -->
    <div class="section-head">
        <div>
            <h2>
                <?= match ($status) {
                    'semua' => 'Semua Barang',
                    'tidaktersedia' => 'Barang Tidak Tersedia',
                    default => 'Barang Tersedia'
                } ?>
            </h2>
        </div>
        <a href="posting_barang.php" class="btn btn-outline btn-sm"><?= icon('plus', 16) ?> Bagikan Barang</a>
    </div>

    <div class="item-grid">
        <?php if ($jumlah > 0): ?>
            <?php while ($b = mysqli_fetch_assoc($hasil)): ?>
                <?= kartu_barang($b, $namaLogin) ?>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty">
                <div class="empty-ico"><?= icon('search', 32) ?></div>
                <h3><?= $ada_filter ? 'Barang tidak ditemukan' : 'Belum ada barang tersedia' ?></h3>
                <p>
                    <?= $ada_filter
                        ? 'Coba kata kunci lain, ganti kategori, atau longgarkan filter kondisi.'
                        : 'Jadilah yang pertama membagikan barang layak pakai untuk sesama civitas kampus.' ?>
                </p>
                <a href="<?= $ada_filter ? 'beranda.php#katalog' : 'posting_barang.php' ?>" class="btn btn-amber">
                    <?= $ada_filter ? 'Tampilkan semua barang' : 'Bagikan Barang Pertama' ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php layout_close(); ?>