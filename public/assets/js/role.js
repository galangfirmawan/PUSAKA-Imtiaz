
// Menutup notifikasi berhasil
function closeSuccessModal() {
    const modal = document.getElementById('successModal');

    if (!modal) {
        return;
    }

    modal.classList.add('closing');

    setTimeout(() => {
        modal.remove();
    }, 200);
}

// Menutup notifikasi error
function closeErrorModal() {
    const modal = document.getElementById('errorModal');

    if (!modal) {
        return;
    }

    modal.classList.add('closing');

    setTimeout(() => {
        modal.remove();
    }, 200);
}

// Membuka modal detail role
function openRoleDetail(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) {
        return;
    }

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Menutup modal detail role
function closeRoleDetail(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) {
        return;
    }

    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// Membuka modal konfirmasi hapus role
function openRoleDelete(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) {
        return;
    }

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Menutup modal konfirmasi hapus role
function closeRoleDelete(modalId) {
    const modal = document.getElementById(modalId);

    if (!modal) {
        return;
    }

    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// Mengirim form penghapusan role
function submitRoleDelete(modalId) {
    const roleId = modalId.replace('roleDelete', '');
    const form = document.getElementById('roleDeleteForm' + roleId);

    if (!form) {
        return;
    }

    form.submit();
}

// Menutup modal ketika area luar diklik
document.addEventListener('click', function (event) {
    if (event.target.classList.contains('role-detail-overlay')) {
        event.target.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (event.target.classList.contains('role-delete-overlay')) {
        event.target.classList.remove('show');
        document.body.style.overflow = '';
    }
});

// Menutup modal menggunakan tombol Escape
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.querySelectorAll(
            '.role-detail-overlay.show, .role-delete-overlay.show'
        ).forEach(function (modal) {
            modal.classList.remove('show');
        });

        document.body.style.overflow = '';
    }
});
