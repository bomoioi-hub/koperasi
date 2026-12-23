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

// Alamat dasar aplikasi, dari <meta name="app-url"> di header (sebelumnya tidak pernah didefinisikan)
const APP_URL = (document.querySelector('meta[name="app-url"]')?.getAttribute('content') || '').replace(/\/$/, '');

/** Escape teks sebelum disisipkan ke HTML */
const escapeHtml = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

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
    icon.className = savedTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';

    btn.addEventListener('click', () => {
        const current = html.getAttribute('data-bs-theme');
        const next    = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        icon.className = next === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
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

        // Baris "Belum ada data" berupa satu sel colspan membuat DataTables
        // memunculkan peringatan "Incorrect column count". Lepas baris itu dan
        // pakai isinya sebagai pesan tabel kosong bawaan DataTables.
        let pesanKosong = 'Tidak ada data tersedia.';
        const selKosong = table.querySelector('tbody > tr:only-child > td[colspan]');
        if (selKosong) {
            pesanKosong = selKosong.innerHTML;
            selKosong.parentElement.remove();
        }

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
                emptyTable    : pesanKosong,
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
/** Kirim aksi sebagai POST bertoken CSRF (aksi hapus/toggle ditolak bila lewat GET) */
function kirimPost(url) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    const token = document.createElement('input');
    token.type  = 'hidden';
    token.name  = 'csrf_token';
    token.value = CSRF_TOKEN;
    form.appendChild(token);
    document.body.appendChild(form);
    form.submit();
}

function initDeleteConfirm() {
    // Delegasi: tetap bekerja untuk baris tabel yang digambar ulang DataTables
    document.addEventListener('click', e => {
        const el = e.target.closest('[data-confirm-delete], a[href*="action=hapus"], a[href*="action=toggle"]');
        if (!el) return;
        const target = el.getAttribute('href') || el.getAttribute('data-url');
        if (!target || target === '#') return;
        e.preventDefault();

        if (!el.hasAttribute('data-confirm-delete') || typeof Swal === 'undefined') {
            if (!el.hasAttribute('data-confirm-delete') || confirm('Hapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
                kirimPost(target);
            }
            return;
        }

        const itemName = escapeHtml(el.getAttribute('data-confirm-delete') || 'data ini');
        const css = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
        Swal.fire({
            title             : 'Konfirmasi hapus',
            html              : `Yakin ingin menghapus <strong>${itemName}</strong>? Tindakan ini tidak dapat dibatalkan.`,
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonColor: css('--neg') || '#c2453d',
            cancelButtonColor : css('--text-3') || '#687384',
            confirmButtonText : 'Ya, hapus',
            cancelButtonText  : 'Batal',
            reverseButtons    : true,
        }).then(result => {
            if (result.isConfirmed) kirimPost(target);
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
    if (!document.getElementById('notifList')) return;
    loadNotifikasi();
    setInterval(loadNotifikasi, 60000);

    // Tandai semua dibaca lewat API (sebelumnya menaut ke rute yang tidak ada)
    document.getElementById('notifReadAll')?.addEventListener('click', e => {
        e.preventDefault();
        const body = new URLSearchParams({ csrf_token: CSRF_TOKEN });
        fetch(APP_URL + '/api/notifikasi-baca', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
            body,
        }).then(() => loadNotifikasi()).catch(() => {});
    });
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
                <a href="${escapeHtml(n.url || '#')}" class="dropdown-item notif-item">
                    <div class="d-flex gap-2 align-items-start">
                        <span class="status-dot mt-2" style="background:${n.dibaca ? 'var(--line-strong)' : 'var(--accent)'}"></span>
                        <div class="min-w-0">
                            <div class="small ${n.dibaca ? 'text-secondary' : 'fw-medium'}">${escapeHtml(n.judul)}</div>
                            <div class="text-muted text-truncate" style="font-size:.75rem;">${escapeHtml(n.pesan)}</div>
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
    // Setiap langkah berdiri sendiri: bila satu pustaka CDN gagal dimuat,
    // fitur lain (tombol hapus, notifikasi, sidebar) tetap berjalan
    [initSidebar, initDarkMode, initDataTables, initDeleteConfirm, initFlashMessages,
     initRupiahInputs, initNotifikasi, initAjaxGlobal].forEach(fn => {
        try { fn(); } catch (err) { console.error('[SiKUAN] ' + fn.name + ':', err); }
    });

    if (typeof bootstrap !== 'undefined') {
        // Aktifkan semua Bootstrap tooltip
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });

        // Aktifkan semua Bootstrap popover
        document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
            new bootstrap.Popover(el);
        });
    }
});

// Ekspor fungsi utilitas agar bisa dipanggil dari halaman lain
window.konfirmasiApproval = konfirmasiApproval;
window.formatRupiah       = formatRupiah;
