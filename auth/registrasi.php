<?php
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namalengkap = trim($_POST['namalengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulangipassword = $_POST['ulangipassword'] ?? '';
    $nohp = trim($_POST['nohp'] ?? '');


    // cek input
    if (
        $namalengkap === '' ||
        $email === '' ||
        $password === '' ||
        $ulangipassword === '' ||
        $nohp === ''
    ) {
        header("Location: registrasi.php?error=kosong");
        exit();
    }

    // cek kesamaan password
    if ($password !== $ulangipassword) {
        header("Location: registrasi.php?error=password");
        exit();
    }

    // cek email yang sudah ada
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT email FROM tbl_users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        header("Location: registrasi.php?error=email");
        exit();
    }

    // Simpan data pengguna
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO tbl_users
        (namalengkap, email, password, ulangipassword, nohp)
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $namalengkap,
        $email,
        $password,
        $ulangipassword,
        $nohp
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php?success=1");
        exit();
    } else {
        echo "Pendaftaran gagal: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - ReUsePoli</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
    <div class="auth-shell">
        <aside class="auth-side">
            <a href="login.php" class="brand">
                <span class="brand-mark"><svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15" />
                        <path d="M5 19c3-5 6-8 10-10" />
                    </svg></span>
                <span class="brand-text">ReUsePoli <small>Campus Reuse</small></span>
            </a>
            <div>
                <h2>Barang bekas layak pakai, <em>berguna lagi</em> untuk kampus.</h2>
                <p>Platform berbagi barang dan sumber daya antar civitas Polibatam. Bukan jual-beli — semua gratis.</p>
                <ul class="auth-points">
                    <li><svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 5 5 9-10" />
                        </svg>Katalog barang layak pakai lengkap dengan kondisi</li>
                    <li><svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 5 5 9-10" />
                        </svg>Hubungi pemilik barang langsung</li>
                </ul>
            </div>
            <span style="font-size:12.5px;color:rgba(255,255,255,.6);position:relative;z-index:1">Politeknik Negeri
                Batam</span>
        </aside>
        <main class="auth-main">
            <div class="auth-box">
                <h1>Buat akun ReUsePoli</h1>
                <p class="sub">Gratis untuk seluruh civitas kampus.</p>

                <?php if (isset($_GET['error'])): ?>
                    <?php if ($_GET['error'] === 'kosong'): ?>
                        <div class="alert alert-error" role="alert">Semua kolom wajib diisi.</div>
                    <?php elseif ($_GET['error'] === 'password'): ?>
                        <div class="alert alert-error" role="alert">Konfirmasi password tidak cocok.</div>
                    <?php elseif ($_GET['error'] === 'email'): ?>
                        <div class="alert alert-error" role="alert">Email ini sudah terdaftar. Silakan gunakan email lain.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <form action="" method="POST" id="form-registrasi">
                    <p class="form-section-label">Informasi pribadi</p>

                    <div class="form-group">
                        <label for="namalengkap">Nama Lengkap</label>
                        <input type="text" id="namalengkap" name="namalengkap" placeholder="Masukkan nama lengkap"
                            required autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email aktif" required
                            autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="nohp">Nomor WhatsApp Aktif</label>
                        <input type="text" id="nohp" name="nohp" placeholder="Contoh: 08123xxxxxx" required
                            autocomplete="tel">
                        <p class="form-hint">Dipakai pengguna lain untuk menghubungimu terkait barang yang kamu bagikan.
                        </p>
                    </div>

                    <p class="form-section-label">Keamanan akun</p>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Buat password" required
                            autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="ulangipassword">Konfirmasi Password</label>
                        <input type="password" id="ulangipassword" name="ulangipassword"
                            placeholder="Ketik ulang password" required autocomplete="new-password">
                        <p id="pesanPassword" class="pw-msg" role="alert"></p>
                    </div>

                    <button type="submit" class="btn btn-amber auth-submit">Daftar Sekarang</button>
                </form>

                <p class="auth-footer">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
            </div>
        </main>
    </div>

    <script src="../script/script.js"></script>
</body>

</html>