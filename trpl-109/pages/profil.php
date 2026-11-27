<?php
require_once __DIR__ . '/../partials/layout.php';
$host = "localhost";
$user = "root";
$password = "";
$database = "penggunaanbarangkembali";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM tbl_users";
$result = mysqli_query($koneksi, $sql);
$rowCount = mysqli_num_rows($result);
if ($result) {
    $user = mysqli_fetch_assoc($result);
} else {
    $user = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $namalengkap = mysqli_real_escape_string($koneksi, $_POST['namalengkap']);
    $nohp = mysqli_real_escape_string($koneksi, $_POST['nohp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $updateSql = "UPDATE tbl_users SET namalengkap = '$namalengkap', nohp = '$nohp' WHERE email = '$email'";

    if (mysqli_query($koneksi, $updateSql)) {
        echo "<script>alert('Perubahan berhasil disimpan!'); window.location='beranda.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan perubahan: " . mysqli_error($koneksi) . "');</script>";
    }
}
session_start();

$email = $_SESSION['user'] ?? '';

if ($email === '') {
    header('Location: ../auth/login.php');
    exit;
}

$email_aman = mysqli_real_escape_string($koneksi, $email);

$sql = "SELECT * FROM tbl_users WHERE email = '$email_aman' LIMIT 1";
$result = mysqli_query($koneksi, $sql);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}
?>

<?php
$pesan_error = [
    'data'     => 'Data tidak valid. Periksa kembali isian profilmu.',
    'upload'   => 'Upload foto gagal. Silakan coba lagi.',
    'ukuran'   => 'Ukuran foto terlalu besar.',
    'format'   => 'Format foto harus JPG, PNG, atau WEBP.',
    'folder'   => 'Folder penyimpanan foto tidak dapat dibuat.',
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
    <div class="alert alert-error"><?= icon('info', 18) ?><?= e($pesan_error[$_GET['error']] ?? 'Terjadi kesalahan. Silakan coba lagi.') ?></div>
<?php endif; ?>

<div class="profile-hero"></div>
<div class="profile-card">
    <form action="proses_foto_profil.php" method="POST" enctype="multipart/form-data">

        <div class="profile-top">
            <div class="avatar avatar-lg foto-user">
                <?php if (!empty($user['foto'])): ?>
                    <img src="../assets/profil/<?= e(basename($user['foto'])) ?>" alt="Foto profil"
                         onerror="this.remove()">
                <?php endif; ?>
                <span><?= e(inisial($user['namalengkap'])) ?></span>
            </div>
            <div style="flex:1;min-width:180px">
                <h1><?= e($user['namalengkap']) ?></h1>
                <p><?= e($user['email']) ?></p>
            </div>
            <label for="foto-input" class="btn btn-outline btn-sm photo-btn"><?= icon('image', 16) ?> Ganti Foto</label>
            <input type="file" id="foto-input" name="foto" accept="image/jpeg,image/png,image/webp" style="display:none" data-preview="foto-preview-profil">
        </div>
        <div class="photo-preview" style="margin-bottom:18px"><img id="foto-preview-profil" src="" alt="Pratinjau foto profil"></div>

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
