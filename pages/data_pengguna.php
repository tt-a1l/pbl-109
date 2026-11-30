<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../admin/cek_login.php';
require_once __DIR__ . '/../partials/layout.php';

// ambil semua data pengguna
$query = mysqli_query(
    $koneksi,
    "SELECT id_user, namalengkap, email, nohp
     FROM tbl_users
     ORDER BY id_user DESC"
);

if (!$query) {
    die("Gagal mengambil data pengguna.");
}

$total = mysqli_num_rows($query);
$current = basename($_SERVER['PHP_SELF']);
?>

<?php layout_open('Data Pengguna', 'admin', 'pengguna'); ?>

<div class="page-head">
    <div>
        <h1>Data Pengguna</h1>
        <p>Daftar akun yang terdaftar di ReUsePoli.</p>
    </div>
    <span class="badge st-tersedia"><?= icon('users', 15) ?> Total <?= $total ?> pengguna</span>
</div>

<div class="table-wrap">
    <table class="tbl">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. HP</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($total > 0):
                $no = 1; ?>
                <?php while ($p = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="cell-item" style="min-width:0"><span
                                    class="avatar avatar-sm"><?= e(inisial($p['namalengkap'] ?? '')) ?></span><b><?= e($p['namalengkap'] ?? '') ?></b>
                            </div>
                        </td>
                        <td><?= e($p['email'] ?? '') ?></td>
                        <td><?= e($p['nohp'] ?? '-') ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;padding:28px;color:var(--muted)">Belum ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php layout_close(); ?>