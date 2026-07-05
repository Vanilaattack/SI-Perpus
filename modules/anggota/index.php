<?php
/**
 * modules/anggota/index.php — Daftar Anggota
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Data Anggota';
require_once '../../includes/header.php';

$pesan = $_GET['pesan'] ?? '';

// Filter kategori
$filter_kat = escape($_GET['kategori'] ?? '');

// Search
$cari  = escape($_GET['cari'] ?? '');

// Build WHERE
$conditions = [];
if ($cari !== '') {
    $conditions[] = "(nama_anggota LIKE '%$cari%' OR kode_anggota LIKE '%$cari%' OR no_telp LIKE '%$cari%')";
}
if ($filter_kat !== '') {
    $conditions[] = "kategori = '$filter_kat'";
}
$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$query = mysqli_query($koneksi,
    "SELECT * FROM anggota $where ORDER BY id_anggota ASC"
);
$total = mysqli_num_rows($query);
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Data Anggota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Anggota</li>
                </ol>
            </nav>
        </div>
        <a href="tambah.php" class="btn btn-primary-perpus no-print">
            <i class="bi bi-plus-circle me-1"></i>Tambah Anggota
        </a>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-check-circle-fill"></i>Data anggota berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'hapus'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-trash-fill"></i>Data anggota berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'masih_pinjam'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill"></i>Tidak bisa dihapus — anggota masih memiliki pinjaman aktif.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill"></i>Gagal menyimpan data.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Anggota</span>
            <span class="badge" style="background:rgba(255,255,255,0.2);font-size:0.78rem;"><?= $total ?> data</span>
        </div>
        <div class="card-body">
            <!-- Toolbar: Search + Filter -->
            <div class="d-flex flex-wrap gap-2 align-items-center mb-3 no-print">
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center w-100">
                    <!-- Search -->
                    <div class="search-box flex-grow-1" style="max-width:280px;">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="cari" class="form-control"
                               placeholder="Cari nama / kode / telp..."
                               value="<?= htmlspecialchars($cari) ?>">
                    </div>

                    <!-- Filter Kategori — dropdown -->
                    <select name="kategori" class="form-select" style="width:auto;min-width:160px;"
                            onchange="this.form.submit()">
                        <option value=""   <?= $filter_kat === ''           ? 'selected' : '' ?>>Semua Kategori</option>
                        <option value="Pelajar"     <?= $filter_kat === 'Pelajar'     ? 'selected' : '' ?>>Pelajar</option>
                        <option value="Non-Pelajar" <?= $filter_kat === 'Non-Pelajar' ? 'selected' : '' ?>>Non-Pelajar</option>
                    </select>

                    <button type="submit" class="btn btn-secondary-perpus">Cari</button>
                    <?php if ($cari || $filter_kat): ?>
                        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th style="width:45px;">No</th>
                            <th>Kode</th>
                            <th>Nama Anggota</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Tgl Daftar</th>
                            <th class="no-print" style="width:90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox d-block fs-4 mb-1"></i>
                                    <?= ($cari || $filter_kat) ? 'Tidak ada hasil yang cocok.' : 'Belum ada data anggota.' ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <span class="badge <?= $row['kategori'] === 'Pelajar' ? 'badge-pelajar' : 'badge-nonpelajar' ?>">
                                            <?= htmlspecialchars($row['kode_anggota']) ?>
                                        </span>
                                    </td>
                                    <td><strong><?= htmlspecialchars($row['nama_anggota']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                                    <td><?= htmlspecialchars($row['no_telp'] ?: '-') ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_daftar'])) ?></td>
                                    <td class="no-print">
                                        <a href="edit.php?id=<?= $row['id_anggota'] ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id_anggota'] ?>" class="btn-action btn-delete btn-confirm-delete" title="Hapus">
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
