<?php
/**
 * modules/peminjaman/tambah.php — Tambah Peminjaman
 * Otomatis mengurangi stok buku saat disimpan.
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Tambah Peminjaman';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota        = (int)($_POST['id_anggota'] ?? 0);
    $id_buku           = (int)($_POST['id_buku'] ?? 0);
    $tgl_pinjam        = escape($_POST['tgl_pinjam'] ?? date('Y-m-d'));
    $tgl_harus_kembali = escape($_POST['tgl_harus_kembali'] ?? '');
    $id_petugas        = (int)$_SESSION['id_petugas'];

    if (!$id_anggota || !$id_buku || !$tgl_harus_kembali) {
        $error = 'Semua field wajib diisi.';
    } else {
        // Cek stok buku
        $stmt_stok = mysqli_prepare($koneksi, "SELECT stok FROM buku WHERE id_buku = ?");
        mysqli_stmt_bind_param($stmt_stok, 'i', $id_buku);
        mysqli_stmt_execute($stmt_stok);
        $res_stok = mysqli_stmt_get_result($stmt_stok);
        $buku_row = mysqli_fetch_assoc($res_stok);
        mysqli_stmt_close($stmt_stok);

        if (!$buku_row || $buku_row['stok'] <= 0) {
            $error = 'Stok buku habis. Tidak dapat meminjam buku ini.';
        } else {
            // Cek anggota tidak sedang pinjam buku yang sama
            $stmt_cek = mysqli_prepare($koneksi,
                "SELECT COUNT(*) FROM peminjaman WHERE id_anggota=? AND id_buku=? AND status='dipinjam'"
            );
            mysqli_stmt_bind_param($stmt_cek, 'ii', $id_anggota, $id_buku);
            mysqli_stmt_execute($stmt_cek);
            $res_cek = mysqli_stmt_get_result($stmt_cek);
            $sudah_pinjam = mysqli_fetch_row($res_cek)[0];
            mysqli_stmt_close($stmt_cek);

            if ($sudah_pinjam > 0) {
                $error = 'Anggota ini sudah meminjam buku yang sama dan belum dikembalikan.';
            } else {
                // Mulai transaksi
                mysqli_begin_transaction($koneksi);
                try {
                    // Insert peminjaman
                    $stmt = mysqli_prepare($koneksi,
                        "INSERT INTO peminjaman (id_anggota, id_buku, id_petugas, tgl_pinjam, tgl_harus_kembali, status)
                         VALUES (?, ?, ?, ?, ?, 'dipinjam')"
                    );
                    mysqli_stmt_bind_param($stmt, 'iiiss',
                        $id_anggota, $id_buku, $id_petugas, $tgl_pinjam, $tgl_harus_kembali
                    );
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    // Kurangi stok buku
                    $stmt_upd = mysqli_prepare($koneksi,
                        "UPDATE buku SET stok = stok - 1 WHERE id_buku = ? AND stok > 0"
                    );
                    mysqli_stmt_bind_param($stmt_upd, 'i', $id_buku);
                    mysqli_stmt_execute($stmt_upd);
                    mysqli_stmt_close($stmt_upd);

                    mysqli_commit($koneksi);
                    header('Location: index.php?pesan=berhasil');
                    exit;
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
                }
            }
        }
    }
}

// Ambil data anggota & buku untuk dropdown
$anggota_list = mysqli_query($koneksi, "SELECT id_anggota, kode_anggota, nama_anggota FROM anggota ORDER BY nama_anggota");
$buku_list    = mysqli_query($koneksi, "SELECT id_buku, kode_buku, judul_buku, stok FROM buku WHERE stok > 0 ORDER BY judul_buku");

require_once '../../includes/header.php';
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Tambah Peminjaman</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Peminjaman</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-x-circle-fill me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><i class="bi bi-arrow-up-right-circle me-1"></i>Form Peminjaman Buku</div>
        <div class="card-body p-4">
            <form method="POST" id="form-peminjaman">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Anggota <span class="text-danger">*</span></label>
                        <select name="id_anggota" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php while ($a = mysqli_fetch_assoc($anggota_list)): ?>
                                <option value="<?= $a['id_anggota'] ?>"
                                    <?= (($_POST['id_anggota'] ?? '') == $a['id_anggota']) ? 'selected' : '' ?>>
                                    [<?= htmlspecialchars($a['kode_anggota']) ?>] <?= htmlspecialchars($a['nama_anggota']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Buku <span class="text-danger">*</span></label>
                        <select name="id_buku" class="form-select" required>
                            <option value="">-- Pilih Buku (stok tersedia) --</option>
                            <?php while ($b = mysqli_fetch_assoc($buku_list)): ?>
                                <option value="<?= $b['id_buku'] ?>"
                                    <?= (($_POST['id_buku'] ?? '') == $b['id_buku']) ? 'selected' : '' ?>>
                                    [<?= htmlspecialchars($b['kode_buku']) ?>] <?= htmlspecialchars($b['judul_buku']) ?>
                                    (Stok: <?= $b['stok'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_pinjam" class="form-control"
                               value="<?= $_POST['tgl_pinjam'] ?? date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harus Dikembalikan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_harus_kembali" class="form-control"
                               value="<?= $_POST['tgl_harus_kembali'] ?? '' ?>" required>
                        <div class="form-text">Default: 7 hari dari tanggal pinjam</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Petugas</label>
                        <input type="text" class="form-control" readonly
                               value="<?= htmlspecialchars($_SESSION['nama_petugas']) ?>">
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-perpus">
                        <i class="bi bi-save me-1"></i>Simpan Peminjaman
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
