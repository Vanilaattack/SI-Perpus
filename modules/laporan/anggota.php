<?php
/**
 * modules/laporan/anggota.php — Laporan Data Anggota
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

$page_title = 'Laporan Anggota';
require_once '../../includes/header.php';

// Filter
$filter_kat = escape($_GET['kategori'] ?? '');
$where = '';
if ($filter_kat) {
    $where = "WHERE kategori = '$filter_kat'";
}

$query = mysqli_query($koneksi, "SELECT * FROM anggota $where ORDER BY id_anggota ASC");
$total = mysqli_num_rows($query);

$total_anggota    = (int) mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM anggota"))[0];
$total_pelajar    = (int) mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM anggota WHERE kategori='Pelajar'"))[0];
$total_nonpelajar = (int) mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM anggota WHERE kategori='Non-Pelajar'"))[0];
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Laporan Data Anggota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan Anggota</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 no-print">
            <button id="btn-print-laporan" class="btn btn-primary-perpus">
                <i class="bi bi-printer me-1"></i>Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Print Header -->
    <div class="print-header text-center mb-4">
        <h3>PERPUSTAKAAN</h3>
        <h4>LAPORAN DATA ANGGOTA</h4>
        <p>Dicetak: <?= date('d/m/Y H:i') ?></p>
        <hr>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card bg-green-1">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-number"><?= number_format($total_anggota) ?></div>
                    <div class="stat-label">Total Anggota</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-green-2">
                <div class="stat-icon"><i class="bi bi-person-fill"></i></div>
                <div>
                    <div class="stat-number"><?= $total_pelajar ?></div>
                    <div class="stat-label">Anggota Pelajar</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-green-3">
                <div class="stat-icon"><i class="bi bi-person-workspace"></i></div>
                <div>
                    <div class="stat-number"><?= $total_nonpelajar ?></div>
                    <div class="stat-label">Anggota Non-Pelajar</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter — dropdown -->
    <div class="no-print mb-3 d-flex align-items-center gap-2">
        <label class="form-label mb-0 text-muted" style="font-size:0.82rem;white-space:nowrap;">Filter Kategori:</label>
        <select class="form-select" style="width:auto;min-width:175px;"
                onchange="window.location.href='anggota.php?kategori='+this.value">
            <option value=""           <?= $filter_kat === ''           ? 'selected' : '' ?>>Semua Anggota</option>
            <option value="Pelajar"    <?= $filter_kat === 'Pelajar'    ? 'selected' : '' ?>>Pelajar</option>
            <option value="Non-Pelajar"<?= $filter_kat === 'Non-Pelajar'? 'selected' : '' ?>>Non-Pelajar</option>
        </select>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="bi bi-table me-1"></i>Daftar Anggota</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Anggota</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Tgl Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Tidak ada data.</td>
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
                                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                                    <td><?= htmlspecialchars($row['no_telp'] ?: '-') ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tgl_daftar'])) ?></td>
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
