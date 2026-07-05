<?php
/**
 * modules/peminjaman/index.php — Daftar Peminjaman
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Peminjaman';
require_once '../../includes/header.php';

$pesan = $_GET['pesan'] ?? '';

// Filter status
$filter = escape($_GET['status'] ?? 'semua');
$where  = '';
if ($filter === 'dipinjam') {
    $where = "WHERE p.status = 'dipinjam'";
} elseif ($filter === 'dikembalikan') {
    $where = "WHERE p.status = 'dikembalikan'";
} elseif ($filter === 'terlambat') {
    $where = "WHERE p.status = 'dipinjam' AND p.tgl_harus_kembali < CURDATE()";
}

$query = mysqli_query($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, b.judul_buku, b.kode_buku,
            DATEDIFF(CURDATE(), p.tgl_harus_kembali) AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     $where
     ORDER BY p.id_peminjaman ASC"
);
$total = mysqli_num_rows($query);
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Peminjaman Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Peminjaman</li>
                </ol>
            </nav>
        </div>
        <a href="tambah.php" class="btn btn-primary-perpus no-print">
            <i class="bi bi-plus-circle me-1"></i>Tambah Peminjaman
        </a>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-check-circle-fill me-2"></i>Transaksi peminjaman berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'hapus'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-trash me-2"></i>Data peminjaman berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill me-2"></i>Gagal. Stok buku mungkin habis atau data tidak valid.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-1"></i>Daftar Peminjaman</span>
        </div>
        <div class="card-body">
            <!-- Filter Status — dropdown -->
            <div class="d-flex align-items-center gap-2 mb-3 no-print">
                <label class="form-label mb-0 text-muted" style="white-space:nowrap;font-size:0.82rem;">Filter:</label>
                <select class="form-select" style="width:auto;min-width:175px;"
                        onchange="window.location.href='?status='+this.value">
                    <?php
                    $opts = [
                        'semua'        => 'Semua Transaksi',
                        'dipinjam'     => 'Sedang Dipinjam',
                        'terlambat'    => 'Terlambat',
                        'dikembalikan' => 'Sudah Dikembalikan',
                    ];
                    foreach ($opts as $val => $label):
                    ?>
                        <option value="<?= $val ?>" <?= $filter === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th style="width:40px;">No</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Harus Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th class="no-print" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-4 d-block mb-1"></i>Tidak ada data.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <?php
                                $terlambat = ($row['status'] === 'dipinjam' && $row['hari_telat'] > 0);
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_anggota']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['kode_anggota']) ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['judul_buku']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['kode_buku']) ?></small>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_pinjam'])) ?></td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?>
                                        <?php if ($terlambat): ?>
                                            <br><small class="text-danger fw-600">+<?= $row['hari_telat'] ?> hari</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] === 'dikembalikan' && $row['tgl_kembali_aktual']): ?>
                                            <?= date('d/m/Y', strtotime($row['tgl_kembali_aktual'])) ?>
                                        <?php else: ?>
                                            <?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($terlambat): ?>
                                            <span class="badge badge-terlambat rounded-pill">Terlambat</span>
                                        <?php elseif ($row['status'] === 'dipinjam'): ?>
                                            <span class="badge badge-dipinjam rounded-pill">Dipinjam</span>
                                        <?php else: ?>
                                            <span class="badge badge-dikembalikan rounded-pill">Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="no-print">
                                        <a href="lihat.php?id=<?= $row['id_peminjaman'] ?>"
                                           class="btn-action btn-view" title="Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <?php if ($row['status'] === 'dipinjam'): ?>
                                            <a href="<?= $base_url ?>/modules/pengembalian/tambah.php?id_pinjam=<?= $row['id_peminjaman'] ?>"
                                               class="btn-action btn-edit" title="Kembalikan">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
