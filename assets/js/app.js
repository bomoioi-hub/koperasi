/**
 * SiKUAN — Sistem Informasi Keuangan Koperasi
 * JavaScript Utama Aplikasi
 *
 * Berisi: toggle sidebar, dark mode, inisialisasi DataTables,
 *         konfirmasi SweetAlert2, polling notifikasi, dan AJAX global.
 */

'use strict';

// ============================================================
// CSRF TOKEN — diambil dari meta tag untuk digunakan di AJAX
// ============================================================
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// ============================================================
// SIDEBAR TOGGLE
// ============================================================
const sidebarToggleBtn = document.getElementById('sidebarToggle');
const body            = document.body;

function initSidebar() {
    if (!sidebarToggleBtn) return;

    // Muat status sidebar dari localStorage
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        body.classList.add('sidebar-collapsed');
    }

    sidebarToggleBtn.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            // Di mobile: buka/tutup overlay
            body.classList.toggle('sidebar-open');
        } else {
            // Di desktop: perkecil/perbesar sidebar
            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed'));
        }
    });

    // Tutup sidebar saat klik di luar (mobile)
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768 &&
            !e.target.closest('#sidebar') &&
            !e.target.closest('#sidebarToggle')) {
            body.classList.remove('sidebar-open');
        }
    });
}

// ============================================================
// DARK MODE TOGGLE
// ============================================================
function initDarkMode() {
    const btn = document.getElementById('darkModeToggle');
    if (!btn) return;

    const html = document.documentElement;
    const icon = btn.querySelector('i');

    // Muat preferensi tema dari localStorage
    const savedTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-bs-theme', savedTheme);
    icon.className = savedTheme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';

    btn.addEventListener('click', () => {
        const current = html.getAttribute('data-bs-theme');
        const next    = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        icon.className = next === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
        localStorage.setItem('theme', next);
    });
}

// ============================================================
// DATATABLES — Inisialisasi global
// ============================================================
function initDataTables() {
    // Inisialisasi semua tabel dengan class .dt-table
    document.querySelectorAll('.dt-table').forEach(table => {
        if ($.fn.DataTable.isDataTable(table)) return; // Hindari duplikat inisialisasi

        $(table).DataTable({
            language: {
                search        : 'Cari:',
                lengthMenu    : 'Tampilkan _MENU_ data',
                info          : 'Menampilkan _START_ – _END_ dari _TOTAL_ data',
                infoEmpty     : 'Tidak ada data',
                infoFiltered  : '(difilter dari _MAX_ total data)',
                paginate: {
                    first    : 'Pertama',
                    last     : 'Terakhir',
                    next     : 'Selanjutnya',
                    previous : 'Sebelumnya',
                },
                zeroRecords   : 'Data tidak ditemukan.',
                emptyTable    : 'Tidak ada data tersedia.',
            },
            responsive    : true,
            pageLength    : 25,
            stateSave     : true,
            dom           : "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                            "<'row'<'col-sm-12'tr>>" +
                            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        });
    });
}

// ============================================================
// KONFIRMASI HAPUS — SweetAlert2
// ============================================================
function initDeleteConfirm() {
    document.querySelectorAll('[data-confirm-delete]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const target  = this.getAttribute('href') || this.getAttribute('data-url');
            const itemName = this.getAttribute('data-confirm-delete') || 'data ini';

            Swal.fire({
                title            : 'Konfirmasi Hapus',
                html             : `Apakah Anda yakin ingin menghapus <strong>${itemName}</strong>?<br>Tindakan ini tidak dapat dibatalkan.`,
                icon             : 'warning',
                showCancelButton : true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor : '#6c757d',
                confirmButtonText : '<i class="bi bi-trash3"></i> Ya, Hapus',
                cancelButtonText  : 'Batal',
                reverseButtons   : true,
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = target;
                }
            });
        });
    });
}

// ============================================================
// KONFIRMASI APPROVAL
// ============================================================
function konfirmasiApproval(url, aksi, nominal) {
    const isSetuju = aksi === 'setuju';
    Swal.fire({
        title            : isSetuju ? 'Setujui Pengeluaran?' : 'Tolak Pengeluaran?',
        html             : `Pengeluaran sebesar <strong>${nominal}</strong> akan ${isSetuju ? 'disetujui' : 'ditolak'}.`,
        icon             : isSetuju ? 'question' : 'warning',
        showCancelButton : true,
        confirmButtonColor: isSetuju ? '#28a745' : '#dc3545',
        confirmButtonText : isSetuju ? '<i class="bi bi-check-circle"></i> Setujui' : '<i class="bi bi-x-circle"></i> Tolak',
        cancelButtonText  : 'Batal',
    }).then(result => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// ============================================================
// FLASH MESSAGE AUTO-HIDE
// ============================================================
function initFlashMessages() {
    const alerts = document.querySelectorAll('.alert.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert?.close();
        }, 5000);
    });
}

// ============================================================
// FORMAT RUPIAH — Input otomatis format angka
// ============================================================
function formatRupiah(input) {
    let value = input.value.replace(/[^0-9]/g, '');
    if (value) {
        value = parseInt(value, 10).toLocaleString('id-ID');
    }
    input.value = value;
}

function initRupiahInputs() {
    document.querySelectorAll('[data-rupiah]').forEach(input => {
        input.addEventListener('input', () => formatRupiah(input));
    });
}

// ============================================================
// POLLING NOTIFIKASI (setiap 60 detik)
// ============================================================
function initNotifikasi() {
    loadNotifikasi();
    setInterval(loadNotifikasi, 60000);
}

function loadNotifikasi() {
    fetch(APP_URL + '/api/notifikasi', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.ok ? r.json() : null)
    .then(data => {
        if (!data || !data.items) return;

        const badge = document.querySelector('.notif-badge');
        const list  = document.getElementById('notifList');
        const count = data.items.filter(n => !n.dibaca).length;

        if (badge) {
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        }

        if (list && data.items.length > 0) {
            list.innerHTML = data.items.map(n => `
                <a href="${n.url || '#'}" class="dropdown-item notif-item ${n.dibaca ? '' : 'fw-semibold'}">
                    <div class="d-flex gap-2">
                        <span class="badge bg-${n.tipe} mt-1" style="width:8px;height:8px;border-radius:50%;padding:0;flex-shrink:0;">&nbsp;</span>
                        <div>
                            <div class="small">${n.judul}</div>
                            <div class="text-muted" style="font-size:.78rem;">${n.pesan.substring(0, 60)}…</div>
                        </div>
                    </div>
                </a>
            `).join('');
        }
    })
    .catch(() => {}); // Gagal diam-diam, tidak ganggu UX
}

// ============================================================
// AJAX GLOBAL — Sertakan CSRF token di setiap request POST
// ============================================================
function initAjaxGlobal() {
    if (typeof $ === 'undefined') return;

    $.ajaxSetup({
        beforeSend(xhr, settings) {
            if (settings.type === 'POST' || settings.type === 'PUT' || settings.type === 'DELETE') {
                xhr.setRequestHeader('X-CSRF-Token', CSRF_TOKEN);
            }
        }
    });
}

// ============================================================
// INISIALISASI UTAMA saat DOM siap
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDarkMode();
    initDataTables();
    initDeleteConfirm();
    initFlashMessages();
    initRupiahInputs();
    initNotifikasi();
    initAjaxGlobal();

    // Aktifkan semua Bootstrap tooltip
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el, { trigger: 'hover' });
    });

    // Aktifkan semua Bootstrap popover
    document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
        new bootstrap.Popover(el);
    });
});

// Ekspor fungsi utilitas agar bisa dipanggil dari halaman lain
window.konfirmasiApproval = konfirmasiApproval;
window.formatRupiah       = formatRupiah;
