<?php
/**
 * modules/pengaturan/index.php — Manajemen Petugas (Admin only)
 */
session_start();
require_once '../../config/koneksi.php';
require_once '../../cek_login.php';

// Hanya admin yang bisa akses
if ($_SESSION['level'] !== 'admin') {
    header('Location: ../../dashboard.php?pesan=akses_ditolak');
    exit;
}

$page_title = 'Pengaturan Petugas';
require_once '../../includes/header.php';

$pesan = $_GET['pesan'] ?? '';

$query = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY level DESC, nama_petugas");
$total = mysqli_num_rows($query);
?>

<?php require_once '../../includes/navbar.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="main-content">
    <div class="page-header">
        <div>
            <h4 class="page-title">Pengaturan Petugas</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= $base_url ?>/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pengaturan</li>
                </ol>
            </nav>
        </div>
        <a href="tambah.php" class="btn btn-primary-perpus">
            <i class="bi bi-plus-circle me-1"></i>Tambah Petugas
        </a>
    </div>

    <?php if ($pesan === 'berhasil'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-check-circle-fill me-2"></i>Data petugas berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'hapus'): ?>
        <div class="alert alert-success alert-auto-dismiss alert-dismissible">
            <i class="bi bi-trash me-2"></i>Petugas berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($pesan === 'gagal'): ?>
        <div class="alert alert-danger alert-auto-dismiss alert-dismissible">
            <i class="bi bi-x-circle-fill me-2"></i>Gagal. Username mungkin sudah digunakan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-shield-check fs-5"></i>
                <span>Halaman ini hanya dapat diakses oleh <strong>Administrator</strong>. Kelola akun petugas dengan hati-hati.</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people me-1"></i>Daftar Petugas</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-perpus">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Petugas</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total === 0): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data petugas.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width:36px;height:36px;border-radius:50%;background:var(--blue-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--blue-dark);">
                                                <?= strtoupper(substr($row['nama_petugas'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <strong><?= htmlspecialchars($row['nama_petugas']) ?></strong>
                                                <?php if ($row['id_petugas'] == $_SESSION['id_petugas']): ?>
                                                    <span class="badge bg-success ms-1">Anda</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code><?= htmlspecialchars($row['username']) ?></code></td>
                                    <td>
                                        <span class="badge <?= $row['level'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                            <?= ucfirst($row['level']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id_petugas'] ?>"
                                           class="btn-action btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <?php if ($row['id_petugas'] != $_SESSION['id_petugas']): ?>
                                            <a href="hapus.php?id=<?= $row['id_petugas'] ?>"
                                               class="btn-action btn-delete btn-confirm-delete" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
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
