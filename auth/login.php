<?php
session_start();
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT email FROM tbl_users
         WHERE email = ? AND password = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $email;

        // Login pengguna biasa
        header("Location: ../pages/beranda.php");
        exit();
    }

    header("Location: login.php?error=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ReUsePoli</title>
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
                <h1>Selamat datang kembali</h1>
                <p class="sub">Masuk untuk menjelajahi barang.</p>

                <?php if (isset($_GET['error']) && $_GET['error'] == '1'): ?>
                    <div class="alert alert-error" role="alert">Email atau password salah. Silakan coba lagi.</div>
                <?php endif; ?>
                <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
                    <div class="alert alert-success" role="status">Akun berhasil dibuat! Silakan masuk.</div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="nama@email.com" required
                            autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required
                            autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-amber auth-submit">Masuk</button>
                </form>

                <p class="auth-footer">Belum punya akun? <a href="registrasi.php">Daftar sekarang</a></p>
            </div>
        </main>
    </div>
</body>

</html>