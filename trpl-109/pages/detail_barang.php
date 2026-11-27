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

// Siapkan nomor WA
$nohp_wa = '';
if (!empty($barang['nohp'])) {
    $nohp_clean = preg_replace('/[^0-9]/', '', $barang['nohp']);
    if (strlen($nohp_clean) > 0 && $nohp_clean[0] === '0') {
        $nohp_clean = '62' . substr($nohp_clean, 1);
    }
    $nohp_wa = $nohp_clean;
}

$namaLogin = nama_pengguna_login($koneksi);
$milikku   = $namaLogin !== '' && $namaLogin === $barang['pemilik'];
$tersedia  = $barang['statusbarang'] === 'Tersedia';
$foto      = url_foto($barang['foto'] ?? '');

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

// data untuk skrip pengajuan (aman di-embed)
$dataJs = [
    'user'     => $_SESSION['user'],
    'namaUser' => $namaLogin,
    'wa'       => $nohp_wa,
    'barang'   => [
        'id'       => (int) $barang['id_barang'],
        'nama'     => $barang['namabarang'],
        'kategori' => $barang['kategori'],
        'kondisi'  => $barang['kondisibarang'],
        'pemilik'  => $barang['pemilik'],
        'foto'     => $foto,
    ],
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;

layout_open($barang['namabarang'], 'user', 'beranda');
?>

<nav class="crumbs" aria-label="Breadcrumb">
    <a href="beranda.php">Beranda</a> <span>/</span>
    <a href="beranda.php?kategori=<?= urlencode($barang['kategori']) ?>#katalog"><?= e($barang['kategori']) ?></a> <span>/</span>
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
        <span class="eyebrow" style="color:var(--g600);margin-bottom:0"><?= icon(ikon_kategori($barang['kategori']), 16) ?> <?= e($barang['kategori']) ?></span>
        <h1><?= e($barang['namabarang']) ?></h1>

        <div class="detail-badges">
            <span class="badge <?= kelas_status($barang['statusbarang']) ?>"><i class="dot"></i><?= e($barang['statusbarang']) ?></span>
            <span class="badge <?= kelas_kondisi($barang['kondisibarang']) ?>">Kondisi: <?= e($barang['kondisibarang']) ?></span>
        </div>

        <section class="panel">
            <h2>Informasi Barang</h2>
            <div class="facts">
                <div class="fact"><span>Kategori</span><b><?= icon(ikon_kategori($barang['kategori']), 16) ?><?= e($barang['kategori']) ?></b></div>
                <div class="fact"><span>Kondisi</span><b><?= e($barang['kondisibarang']) ?></b></div>
                <div class="fact"><span>Status ketersediaan</span><b><?= e($barang['statusbarang']) ?></b></div>
                <div class="fact"><span>Diberikan oleh</span><b><?= e($barang['pemilik']) ?></b></div>
            </div>
            <div class="kondisi-note"><?= icon('info', 18) ?><span><b><?= e($barang['kondisibarang']) ?>:</b> <?= e(arti_kondisi($barang['kondisibarang'])) ?></span></div>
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

        <!-- AKSI PENGAJUAN -->
        <?php if ($milikku): ?>
            <div class="cta-box muted">
                <h2>Ini barang yang kamu bagikan</h2>
                <p>Kelola informasi dan status ketersediaannya dari halaman Barang Saya.</p>
                <a href="edit_barang.php?id=<?= (int) $barang['id_barang'] ?>" class="btn btn-green btn-block"><?= icon('pen', 16) ?> Edit Barang</a>
            </div>
        <?php elseif (!$tersedia): ?>
            <div class="cta-box muted">
                <h2>Barang ini sedang tidak tersedia</h2>
                <p>Sedang dipakai atau sudah diambil. Cari barang serupa di bawah atau kembali ke katalog.</p>
                <a href="beranda.php?kategori=<?= urlencode($barang['kategori']) ?>#katalog" class="btn btn-green btn-block">Lihat barang lain</a>
            </div>
        <?php else: ?>
            <div class="cta-box" id="cta-ajukan">
                <h2>Butuh barang ini?</h2>
                <p>Ajukan penggunaan ke pemilik. Tidak ada biaya dan tidak ada pembayaran.</p>

                <div id="info-sudah-ajukan" class="alert alert-info" style="display:none;margin-bottom:14px"></div>

                <?php if ($nohp_wa !== ''): ?>
                    <button type="button" class="btn btn-amber btn-block" data-open-dialog="dialog-ajukan"><?= icon('gift', 18) ?> Ajukan Penggunaan</button>
                <?php else: ?>
                    <button type="button" class="btn btn-amber btn-block" disabled>Pemilik belum mencantumkan kontak</button>
                <?php endif; ?>
                <div class="note-free"><?= icon('shield', 16) ?> Pengajuan dikirim langsung ke pemilik, lalu tercatat di Riwayat Pengajuan-mu.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($serupa): ?>
    <section style="margin-top:46px">
        <div class="section-head">
            <div><h2>Barang Serupa</h2><p>Lainnya di kategori <?= e($barang['kategori']) ?></p></div>
        </div>
        <div class="item-grid">
            <?php foreach ($serupa as $s): ?><?= kartu_barang($s, $namaLogin) ?><?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!$milikku && $tersedia && $nohp_wa !== ''): ?>
<!-- ============ DIALOG PENGAJUAN ============ -->
<dialog id="dialog-ajukan" aria-labelledby="judul-dialog">
    <div class="dialog-head">
        <div>
            <h2 id="judul-dialog">Ajukan Penggunaan</h2>
            <p>Pesan akan dibuka di WhatsApp untuk dikirim ke pemilik.</p>
        </div>
        <button type="button" class="dialog-close" data-close-dialog aria-label="Tutup"><?= icon('x', 18) ?></button>
    </div>

    <div class="dialog-body">
        <div class="mini-item">
            <?php if ($foto): ?><img src="<?= e($foto) ?>" alt=""><?php else: ?><span class="thumb-empty"><?= icon('image', 22) ?></span><?php endif; ?>
            <div><b><?= e($barang['namabarang']) ?></b><span>Dari <?= e($barang['pemilik']) ?> · <?= e($barang['kondisibarang']) ?></span></div>
        </div>

        <form id="form-ajukan" autocomplete="off">
            <div class="form-group">
                <span class="form-label">Jenis penggunaan</span>
                <div class="radio-cards">
                    <label class="radio-card"><input type="radio" name="jenis" value="Dipakai seterusnya" checked><span>Dipakai seterusnya<small>Barang diberikan kepadamu</small></span></label>
                    <label class="radio-card"><input type="radio" name="jenis" value="Dipinjam sementara"><span>Dipinjam sementara<small>Akan dikembalikan</small></span></label>
                </div>
            </div>

            <div class="form-group">
                <label for="aj-keperluan">Keperluan</label>
                <textarea id="aj-keperluan" name="keperluan" rows="3" maxlength="300" required
                    placeholder="Contoh: Untuk mata kuliah Pemrograman Web semester 3."></textarea>
            </div>

            <div class="form-group">
                <label for="aj-tanggal">Rencana pengambilan <span class="opt">(opsional)</span></label>
                <input type="date" id="aj-tanggal" name="tanggal">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-amber" style="flex:1"><?= icon('chat', 18) ?> Kirim lewat WhatsApp</button>
                <button type="button" class="btn btn-outline" data-close-dialog>Batal</button>
            </div>
        </form>

        <div id="ajukan-sukses" style="display:none">
            <div class="alert alert-success"><?= icon('check', 18) ?><span>Pengajuan tercatat. WhatsApp dibuka untuk mengirim pesan ke pemilik.</span></div>
            <div class="form-actions">
                <a href="riwayat.php" class="btn btn-green" style="flex:1">Lihat Riwayat Pengajuan</a>
                <button type="button" class="btn btn-outline" data-close-dialog>Tutup</button>
            </div>
        </div>
    </div>
</dialog>
<?php endif; ?>

<?php
$skrip = '<script src="../script/pengajuan.js"></script>' . "\n"
    . '<script>window.REUSE_DETAIL = ' . json_encode($dataJs, $jsonFlags) . ';</script>' . "\n"
    . <<<'JS'
<script>
(function () {
    var D = window.REUSE_DETAIL, P = window.ReusePengajuan;
    if (!D || !P) return;

    // Beri tahu jika barang ini sudah pernah diajukan
    var box = document.getElementById('info-sudah-ajukan');
    if (box) {
        var pernah = P.load(D.user).filter(function (x) {
            return x.barangId === D.barang.id && x.status === 'Menunggu';
        })[0];
        if (pernah) {
            box.textContent = 'Kamu sudah mengajukan barang ini pada ' + P.formatTanggal(pernah.tanggal) + ' (menunggu respons pemilik).';
            box.style.display = 'flex';
        }
    }

    var form = document.getElementById('form-ajukan');
    if (!form) return;

    var tgl = document.getElementById('aj-tanggal');
    if (tgl) tgl.min = new Date().toISOString().slice(0, 10);

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var jenis = form.elements['jenis'].value;
        var keperluan = form.elements['keperluan'].value.trim();
        var tanggal = form.elements['tanggal'].value;
        if (!keperluan) return;

        var tglTeks = '';
        if (tanggal) {
            tglTeks = new Date(tanggal + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        }

        P.add(D.user, {
            barangId: D.barang.id, nama: D.barang.nama, kategori: D.barang.kategori,
            kondisi: D.barang.kondisi, pemilik: D.barang.pemilik, foto: D.barang.foto,
            jenis: jenis, keperluan: keperluan, rencana: tglTeks
        });

        var pesan = 'Halo ' + D.barang.pemilik + ', saya ' + (D.namaUser || 'pengguna ReUsePoli') +
            ' ingin mengajukan penggunaan barang di ReUsePoli:\n\n' +
            '*' + D.barang.nama + '* (' + D.barang.kategori + ', kondisi ' + D.barang.kondisi + ')\n' +
            'Jenis penggunaan: ' + jenis + '\n' +
            'Keperluan: ' + keperluan + '\n' +
            (tglTeks ? 'Rencana pengambilan: ' + tglTeks + '\n' : '') +
            '\nApakah barang ini masih tersedia? Terima kasih 🙏';

        window.open('https://wa.me/' + D.wa + '?text=' + encodeURIComponent(pesan), '_blank', 'noopener');

        form.style.display = 'none';
        document.getElementById('ajukan-sukses').style.display = 'block';
        if (box) {
            box.textContent = 'Kamu baru saja mengajukan barang ini. Pantau statusnya di Riwayat Pengajuan.';
            box.style.display = 'flex';
        }
    });
})();
</script>
JS;
layout_close($skrip);
