<?php
/**
 * modules/buku/index.php — Daftar Buku
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Data Buku';
require_once '../../includes/header.php';

$pesan = $_GET['pesan'] ?? '';

$cari  = escape($_GET['cari'] ?? '');
$where = '';
if ($cari !== '') {
    $where = "WHERE judul_buku LIKE '%$cari%' OR pengarang LIKE '%$cari%' OR kode_buku LIKE '%$cari%'";
}

$query = mysqli_query($koneksi, "SELECT * FROM buku $where ORDER BY id_buku ASC");
$total = mysqli_num_rows($query);
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Data Buku</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Buku</li>
                </ol>
            </nav>
        </div>
        <a href="tambah.php" class="btn btn-primary-perpus no-print">
            <i class="bi bi-plus-circle me-1"></i>Tambah Buku
        </a>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-check-circle-fill me-2"></i>Data buku berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'hapus'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-trash-fill me-2"></i>Data buku berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill me-2"></i>Gagal. Buku mungkin masih dipinjam.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-1"></i>Daftar Buku</span>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                <form method="GET" class="d-flex gap-2">
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="cari" class="form-control"
                               placeholder="Cari judul / pengarang / kode..."
                               value="<?= htmlspecialchars($cari) ?>">
                    </div>
                    <button type="submit" class="btn btn-secondary-perpus">Cari</button>
                    <?php if ($cari): ?>
                        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th style="width:40px;">No</th>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th class="no-print" style="width:130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                    <?= $cari ? 'Tidak ada hasil.' : 'Belum ada data buku.' ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><code><?= htmlspecialchars($row['kode_buku']) ?></code></td>
                                    <td><strong><?= htmlspecialchars($row['judul_buku']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['pengarang']) ?></td>
                                    <td><?= htmlspecialchars($row['penerbit'] ?: '-') ?></td>
                                    <td><?= htmlspecialchars($row['tahun_terbit'] ?: '-') ?></td>
                                    <td>
                                        <span class="badge <?= $row['stok'] == 0 ? 'bg-danger' : ($row['stok'] <= 2 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                            <?= $row['stok'] ?>
                                        </span>
                                    </td>
                                    <td class="no-print">
                                        <a href="edit.php?id=<?= $row['id_buku'] ?>"
                                           class="btn-action btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id_buku'] ?>"
                                           class="btn-action btn-delete btn-confirm-delete" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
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
