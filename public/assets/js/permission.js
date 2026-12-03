
// Membuka popup detail permission
function openPermissionDetail(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Menutup popup detail permission
function closePermissionDetail(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// Membuka popup konfirmasi hapus permission
function openPermissionDelete(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Menutup popup konfirmasi hapus permission
function closePermissionDelete(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// Mengirim form penghapusan permission
function submitPermissionDelete(modalId) {
    const permissionId = modalId.replace('permissionDelete', '');
    const form = document.getElementById('permissionDeleteForm' + permissionId);

    if (!form) return;

    form.submit();
}

// Menutup popup notifikasi
function closePermissionAlert(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.add('closing');

    setTimeout(function () {
        modal.remove();
    }, 200);
}

// Menutup popup ketika area luar diklik
document.addEventListener('click', function (event) {
    if (event.target.classList.contains('permission-modal-overlay')) {
        event.target.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (event.target.classList.contains('permission-alert-overlay')) {
        closePermissionAlert(event.target.id);
    }
});

// Menutup popup menggunakan tombol Escape
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.querySelectorAll(
            '.permission-modal-overlay.show'
        ).forEach(function (modal) {
            modal.classList.remove('show');
        });

        document.body.style.overflow = '';
    }
});
