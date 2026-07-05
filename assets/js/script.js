/**
 * SI-PERPUS — script.js
 */

document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // SIDEBAR TOGGLE
    // =========================================================
    const sidebar     = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const btnToggle   = document.getElementById('btn-toggle-sidebar');
    const overlay     = document.getElementById('sidebar-overlay');
    const isMobile    = () => window.innerWidth <= 768;

    function openSidebar() {
        if (isMobile()) {
            sidebar.classList.add('show-mobile');
            if (overlay) overlay.classList.add('show');
        } else {
            sidebar.classList.remove('collapsed');
            if (mainContent) mainContent.classList.remove('expanded');
            localStorage.setItem('sidebar_collapsed', '0');
        }
    }

    function closeSidebar() {
        if (isMobile()) {
            sidebar.classList.remove('show-mobile');
            if (overlay) overlay.classList.remove('show');
        } else {
            sidebar.classList.add('collapsed');
            if (mainContent) mainContent.classList.add('expanded');
            localStorage.setItem('sidebar_collapsed', '1');
        }
    }

    // Restore sidebar state dari localStorage (desktop only)
    if (!isMobile() && localStorage.getItem('sidebar_collapsed') === '1') {
        sidebar.classList.add('collapsed');
        if (mainContent) mainContent.classList.add('expanded');
    }

    if (btnToggle) {
        btnToggle.addEventListener('click', function () {
            if (isMobile()) {
                sidebar.classList.contains('show-mobile') ? closeSidebar() : openSidebar();
            } else {
                sidebar.classList.contains('collapsed') ? openSidebar() : closeSidebar();
            }
        });
    }

    if (overlay) overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function () {
        if (isMobile()) {
            sidebar.classList.remove('collapsed');
            if (mainContent) mainContent.classList.remove('expanded');
        }
    });

    // =========================================================
    // SIDEBAR COLLAPSE SUB-MENU — simpan state di localStorage
    // Sehingga menu yang dibuka TETAP TERBUKA saat pindah halaman
    // dan tidak terpengaruh klik di tempat lain
    // =========================================================
    const COLLAPSE_KEY = 'sidebar_open_menus';

    // Ambil daftar menu yang sedang terbuka
    function getOpenMenus() {
        try { return JSON.parse(localStorage.getItem(COLLAPSE_KEY) || '[]'); }
        catch(e) { return []; }
    }

    function saveOpenMenus(list) {
        localStorage.setItem(COLLAPSE_KEY, JSON.stringify(list));
    }

    // Inisialisasi: restore state SEBELUM Bootstrap collapse berjalan
    // agar tidak ada animasi buka/tutup saat halaman load
    document.querySelectorAll('#sidebar .collapse').forEach(function (collapseEl) {
        const id = collapseEl.id;
        if (!id) return;

        const openMenus = getOpenMenus();
        const shouldOpen = openMenus.includes(id);

        // Jika halaman ini aktif di dalam menu ini, selalu buka
        const hasActive = collapseEl.querySelector('.nav-link.active');

        if (shouldOpen || hasActive) {
            collapseEl.classList.add('show');
            // Update toggle aria
            const trigger = document.querySelector('[data-bs-target="#' + id + '"], [href="#' + id + '"]');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
        } else {
            collapseEl.classList.remove('show');
            const trigger = document.querySelector('[data-bs-target="#' + id + '"], [href="#' + id + '"]');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }

        // Saat menu dibuka/ditutup → simpan ke localStorage
        collapseEl.addEventListener('shown.bs.collapse', function () {
            const list = getOpenMenus();
            if (!list.includes(id)) { list.push(id); saveOpenMenus(list); }
        });
        collapseEl.addEventListener('hidden.bs.collapse', function () {
            const list = getOpenMenus().filter(x => x !== id);
            saveOpenMenus(list);
        });
    });

    // =========================================================
    // AUTO-DISMISS ALERT (4 detik)
    // =========================================================
    document.querySelectorAll('.alert-auto-dismiss').forEach(function (alertEl) {
        setTimeout(function () {
            try { new bootstrap.Alert(alertEl).close(); } catch(e) {}
        }, 4000);
    });

    // =========================================================
    // KONFIRMASI HAPUS
    // =========================================================
    document.querySelectorAll('.btn-confirm-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Yakin ingin menghapus data ini?\nData yang dihapus tidak dapat dikembalikan.')) {
                e.preventDefault();
            }
        });
    });

    // =========================================================
    // VALIDASI FORM PETUGAS
    // =========================================================
    const formPetugas = document.getElementById('form-petugas');
    if (formPetugas) {
        formPetugas.addEventListener('submit', function (e) {
            let valid = true; clearErrors(this);
            const nama     = this.querySelector('[name="nama_petugas"]');
            const username = this.querySelector('[name="username"]');
            const password = this.querySelector('[name="password"]');
            if (nama && nama.value.trim().length < 3)              { showError(nama, 'Nama minimal 3 karakter.'); valid = false; }
            if (username && username.value.trim().length < 4)      { showError(username, 'Username minimal 4 karakter.'); valid = false; }
            if (password && password.value.length > 0 && password.value.length < 6) { showError(password, 'Password minimal 6 karakter.'); valid = false; }
            if (!valid) e.preventDefault();
        });
    }

    // =========================================================
    // VALIDASI FORM ANGGOTA
    // =========================================================
    const formAnggota = document.getElementById('form-anggota');
    if (formAnggota) {
        formAnggota.addEventListener('submit', function (e) {
            let valid = true; clearErrors(this);
            const nama   = this.querySelector('[name="nama_anggota"]');
            const alamat = this.querySelector('[name="alamat"]');
            const telp   = this.querySelector('[name="no_telp"]');
            const kat    = this.querySelector('[name="kategori"]');
            if (nama && nama.value.trim().length < 3)           { showError(nama, 'Nama minimal 3 karakter.'); valid = false; }
            if (alamat && alamat.value.trim() === '')           { showError(alamat, 'Alamat tidak boleh kosong.'); valid = false; }
            if (telp && telp.value.trim() !== '' && !/^[0-9+\-\s]{8,15}$/.test(telp.value.trim())) { showError(telp, 'Format nomor telepon tidak valid.'); valid = false; }
            if (kat && kat.value === '')                         { showError(kat, 'Pilih kategori anggota.'); valid = false; }
            if (!valid) e.preventDefault();
        });
    }

    // =========================================================
    // VALIDASI FORM BUKU
    // =========================================================
    const formBuku = document.getElementById('form-buku');
    if (formBuku) {
        formBuku.addEventListener('submit', function (e) {
            let valid = true; clearErrors(this);
            const judul = this.querySelector('[name="judul_buku"]');
            const stok  = this.querySelector('[name="stok"]');
            const tahun = this.querySelector('[name="tahun_terbit"]');
            if (judul && judul.value.trim().length < 2) { showError(judul, 'Judul buku minimal 2 karakter.'); valid = false; }
            if (stok && (isNaN(stok.value) || parseInt(stok.value) < 0)) { showError(stok, 'Stok harus angka positif.'); valid = false; }
            if (tahun && tahun.value.trim() !== '') {
                const y = parseInt(tahun.value);
                if (isNaN(y) || y < 1900 || y > new Date().getFullYear()) { showError(tahun, 'Tahun terbit tidak valid.'); valid = false; }
            }
            if (!valid) e.preventDefault();
        });
    }

    // =========================================================
    // VALIDASI FORM PEMINJAMAN
    // =========================================================
    const formPinjam = document.getElementById('form-peminjaman');
    if (formPinjam) {
        formPinjam.addEventListener('submit', function (e) {
            let valid = true; clearErrors(this);
            const idAnggota = this.querySelector('[name="id_anggota"]');
            const idBuku    = this.querySelector('[name="id_buku"]');
            const tglPinjam = this.querySelector('[name="tgl_pinjam"]');
            const tglHarus  = this.querySelector('[name="tgl_harus_kembali"]');
            if (idAnggota && idAnggota.value === '') { showError(idAnggota, 'Pilih anggota.'); valid = false; }
            if (idBuku    && idBuku.value    === '') { showError(idBuku,    'Pilih buku.');    valid = false; }
            if (tglPinjam && tglPinjam.value === '') { showError(tglPinjam, 'Tanggal pinjam wajib diisi.'); valid = false; }
            if (tglHarus  && tglHarus.value  === '') { showError(tglHarus,  'Tanggal harus kembali wajib diisi.'); valid = false; }
            if (tglPinjam && tglHarus && tglPinjam.value && tglHarus.value) {
                if (new Date(tglHarus.value) <= new Date(tglPinjam.value)) {
                    showError(tglHarus, 'Tanggal kembali harus setelah tanggal pinjam.'); valid = false;
                }
            }
            if (!valid) e.preventDefault();
        });
    }

    // =========================================================
    // DEFAULT TANGGAL HARI INI
    // =========================================================
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[name="tgl_pinjam"]').forEach(el => { if (!el.value) el.value = today; });
    document.querySelectorAll('input[name="tgl_kembali_aktual"]').forEach(el => { if (!el.value) el.value = today; });

    // AUTO TGL HARUS KEMBALI +7 hari
    const tglPinjamInput = document.querySelector('input[name="tgl_pinjam"]');
    const tglHarusInput  = document.querySelector('input[name="tgl_harus_kembali"]');
    if (tglPinjamInput && tglHarusInput) {
        function setTglKembali() {
            if (tglPinjamInput.value) {
                const d = new Date(tglPinjamInput.value);
                d.setDate(d.getDate() + 7);
                tglHarusInput.value = d.toISOString().split('T')[0];
            }
        }
        tglPinjamInput.addEventListener('change', setTglKembali);
        if (!tglHarusInput.value) setTglKembali();
    }

    // =========================================================
    // HITUNG DENDA REALTIME (form pengembalian)
    // Rp 1.000 / hari keterlambatan
    // =========================================================
    const tglKembaliAktual = document.querySelector('input[name="tgl_kembali_aktual"]');
    const tglHarusSpan     = document.querySelector('[data-tgl-harus]');
    const dendaDisplay     = document.getElementById('denda-display');

    if (tglKembaliAktual && tglHarusSpan && dendaDisplay) {
        function hitungDendaRealtime() {
            const tglKembali = new Date(tglKembaliAktual.value);
            const tglHarus   = new Date(tglHarusSpan.dataset.tglHarus);
            const selisihMs  = tglKembali - tglHarus;
            if (selisihMs > 0) {
                const hari  = Math.ceil(selisihMs / 86400000);
                const denda = hari * 1000; // Rp 1.000/hari
                dendaDisplay.innerHTML =
                    `<span class="text-danger fw-600">` +
                    `Terlambat ${hari} hari &mdash; Denda: <strong>Rp ${denda.toLocaleString('id-ID')}</strong>` +
                    `</span>`;
            } else {
                dendaDisplay.innerHTML =
                    `<span style="color:#2d5a3a;font-weight:600;">Tepat waktu &mdash; Tidak ada denda</span>`;
            }
        }
        tglKembaliAktual.addEventListener('change', hitungDendaRealtime);
        hitungDendaRealtime();
    }

    // =========================================================
    // CETAK LAPORAN
    // =========================================================
    const btnPrint = document.getElementById('btn-print-laporan');
    if (btnPrint) btnPrint.addEventListener('click', () => window.print());

    // =========================================================
    // TOOLTIP Bootstrap
    // =========================================================
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

    // =========================================================
    // HELPERS
    // =========================================================
    function showError(field, msg) {
        field.classList.add('is-invalid');
        let fb = field.nextElementSibling;
        if (!fb || !fb.classList.contains('invalid-feedback')) {
            fb = document.createElement('div');
            fb.classList.add('invalid-feedback');
            field.parentNode.insertBefore(fb, field.nextSibling);
        }
        fb.textContent = msg;
    }

    function clearErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    }

});
