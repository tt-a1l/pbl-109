<?php
require_once __DIR__ . '/../auth/cek_login.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../partials/layout.php';

$email = $_SESSION['user'] ?? '';

if ($email === '') {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil data pengguna yang sedang login
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM tbl_users WHERE email = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

$pesan_error = [
    'data' => 'Data tidak valid. Periksa kembali isian profilmu.',
    'upload' => 'Upload foto gagal. Silakan coba lagi.',
    'ukuran' => 'Ukuran foto terlalu besar.',
    'format' => 'Format foto harus JPG, PNG, atau WEBP.',
    'folder' => 'Folder penyimpanan foto tidak dapat dibuat.',
    'database' => 'Perubahan gagal disimpan ke database.',
];

layout_open('Profil', 'user', 'profil', 'narrow');
?>


<div class="page-head">
    <div>
        <h1>Profil Saya</h1>
        <p>Nomor teleponmu dipakai pemilik barang untuk menghubungimu lewat WhatsApp.</p>
    </div>
</div>

<?php if (($_GET['foto'] ?? '') === 'sukses'): ?>
    <div class="alert alert-success"><?= icon('check', 18) ?>Profil berhasil diperbarui.</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-error">
        <?= icon('info', 18) ?>     <?= e($pesan_error[$_GET['error']] ?? 'Terjadi kesalahan. Silakan coba lagi.') ?>
    </div>
<?php endif; ?>

<div class="profile-hero"></div>
<div class="profile-card">
    <form action="proses_foto_profil.php" method="POST" enctype="multipart/form-data">

        <div class="profile-top">
            <div class="avatar avatar-lg foto-user">
                <?php if (!empty($user['foto'])): ?>
                    <img src="../assets/profil/<?= e(basename($user['foto'])) ?>" alt="Foto profil" onerror="this.remove()">
                <?php endif; ?>
                <span><?= e(inisial($user['namalengkap'])) ?></span>
            </div>
            <div style="flex:1;min-width:180px">
                <h1><?= e($user['namalengkap']) ?></h1>
                <p><?= e($user['email']) ?></p>
            </div>
            <label for="foto-input" class="btn btn-outline btn-sm photo-btn"><?= icon('image', 16) ?> Ganti Foto</label>
            <input type="file" id="foto-input" name="foto" accept="image/jpeg,image/png,image/webp" style="display:none"
                data-preview="foto-preview-profil">
        </div>
        <div class="photo-preview" style="margin-bottom:18px"><img id="foto-preview-profil" src=""
                alt="Pratinjau foto profil"></div>

        <p class="form-section-label">Data akun</p>

        <div class="form-group">
            <label for="namalengkap">Nama Lengkap</label>
            <input type="text" id="namalengkap" name="namalengkap" value="<?= e($user['namalengkap']) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" readonly>
            <p class="form-hint">Email tidak dapat diubah.</p>
        </div>

        <div class="form-group">
            <label for="nohp">Nomor Telepon (WhatsApp)</label>
            <input type="text" id="nohp" name="nohp" value="<?= e($user['nohp']) ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-amber"><?= icon('check', 18) ?> Simpan Perubahan</button>
            <a href="../auth/logout.php" class="btn btn-danger"><?= icon('logout', 16) ?> Keluar</a>
        </div>
    </form>
</div>

<?php layout_close(); ?>