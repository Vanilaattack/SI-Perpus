<?php
/**
 * modules/pengembalian/index.php — Daftar Pengembalian
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Pengembalian';
require_once '../../includes/header.php';

$pesan = $_GET['pesan'] ?? '';

$query = mysqli_query($koneksi,
    "SELECT p.*, a.nama_anggota, a.kode_anggota, b.judul_buku, b.kode_buku,
            DATEDIFF(p.tgl_kembali_aktual, p.tgl_harus_kembali) AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b    ON p.id_buku    = b.id_buku
     WHERE p.status = 'dikembalikan'
     ORDER BY p.id_peminjaman ASC"
);
$total = mysqli_num_rows($query);
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Pengembalian Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pengembalian</li>
                </ol>
            </nav>
        </div>
        <a href="<?= $base_url ?>/modules/peminjaman/index.php?status=dipinjam" class="btn btn-primary-perpus no-print">
            <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian Baru
        </a>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-check-circle-fill me-2"></i>Pengembalian berhasil diproses.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill me-2"></i>Gagal memproses pengembalian.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-1"></i>Riwayat Pengembalian</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Harus Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Denda</th>
                            <th>Status</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada pengembalian.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <?php
                                $denda    = hitungDenda($row['tgl_kembali_aktual'], $row['tgl_harus_kembali']);
                                $terlambat = $row['hari_telat'] > 0;
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_anggota']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['kode_anggota']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_pinjam'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_harus_kembali'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_kembali_aktual'])) ?></td>
                                    <td class="<?= $denda > 0 ? 'text-danger fw-600' : 'text-success' ?>">
                                        <?= formatRupiah($denda) ?>
                                    </td>
                                    <td>
                                        <?php if ($terlambat): ?>
                                            <span class="badge badge-terlambat rounded-pill">
                                                Terlambat <?= $row['hari_telat'] ?> hari
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-dikembalikan rounded-pill">Tepat Waktu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="no-print">
                                        <a href="lihat.php?id=<?= $row['id_peminjaman'] ?>"
                                           class="btn-action btn-view" title="Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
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
