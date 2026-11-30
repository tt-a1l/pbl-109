<?php
session_start();
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT email FROM tbl_admin
         WHERE email = ? AND password = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = $email;

        // Login pengguna biasa
        header("Location: ../pages/admin.php");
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
    <title>Login Admin - ReUsePoli</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
    <div class="auth-shell admin">
        <aside class="auth-side">
            <a href="login.php" class="brand">
                <span class="brand-mark"><svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15" />
                        <path d="M5 19c3-5 6-8 10-10" />
                    </svg></span>
                <span class="brand-text">ReUsePoli <small>Admin</small></span>
            </a>
            <div>
                <h2>Panel <em>pengelola</em> katalog barang.</h2>
                <p>Kelola barang yang dibagikan, pantau ketersediaan, dan jaga katalog tetap rapi.</p>
                <ul class="auth-points">
                    <li><svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15" />
                            <path d="M5 19c3-5 6-8 10-10" />
                        </svg>Pantau seluruh barang</li>
                    <li><svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15" />
                            <path d="M5 19c3-5 6-8 10-10" />
                        </svg>Ubah status ketersediaan</li>
                    <li><svg class="ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15" />
                            <path d="M5 19c3-5 6-8 10-10" />
                        </svg>Hapus barang yang tidak sesuai</li>
                </ul>
            </div>
            <span style="font-size:12.5px;color:rgba(255,255,255,.6);position:relative;z-index:1">Politeknik Negeri
                Batam</span>
        </aside>
        <main class="auth-main">
            <div class="auth-box">
                <span class="admin-tag">Panel Administrator</span>
                <h1>Masuk sebagai admin</h1>
                <p class="sub">Gunakan akun administrator ReUsePoli.</p>

                <?php if (isset($_GET['error']) && $_GET['error'] == '1'): ?>
                    <div class="alert alert-error" role="alert">Email atau password admin salah.</div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="email">Email Admin</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email admin" required
                            autocomplete="username">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password admin"
                            required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-green auth-submit">Masuk sebagai Admin</button>
                </form>
            </div>
        </main>
    </div>
</body>

</html>