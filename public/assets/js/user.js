
document.addEventListener('DOMContentLoaded', function () {

    // User Detail Modal
    const userModal = document.getElementById('userModal');
    const userModalContent = document.getElementById('userModalContent');

    if (!userModal || !userModalContent) {
        console.error('Elemen userModal atau userModalContent tidak ditemukan.');
    } else {

        // Membuka modal detail pengguna
        window.openUserModal = async function (url) {

            userModal.classList.add('active');
            document.body.classList.add('modal-open');

            userModalContent.innerHTML = `
                <div class="user-modal-loading">
                    <span class="material-symbols-rounded">progress_activity</span>
                    <p>Memuat detail pengguna...</p>
                </div>
            `;

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }

                const html = await response.text();

                userModalContent.innerHTML = html;

            } catch (error) {
                console.error('Gagal memuat detail pengguna:', error);

                userModalContent.innerHTML = `
                    <div class="user-modal-error">
                        <span class="material-symbols-rounded">error</span>
                        <p>Detail pengguna gagal dimuat.</p>
                        <small>${error.message}</small>

                        <button type="button" onclick="closeUserModal()">
                            Tutup
                        </button>
                    </div>
                `;
            }
        };

        // Menutup modal detail pengguna
        window.closeUserModal = function () {
            userModal.classList.remove('active');
            document.body.classList.remove('modal-open');
            userModalContent.innerHTML = '';
        };

        // Menutup modal ketika area luar diklik
        userModal.addEventListener('click', function (event) {
            if (event.target === userModal) {
                window.closeUserModal();
            }
        });

        // Menutup modal menggunakan tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && userModal.classList.contains('active')) {
                window.closeUserModal();
            }
        });
    }

    // Custom Alert
    window.closeCustomAlert = function () {
        const alertElement = document.getElementById('customAlert');

        if (!alertElement) return;

        alertElement.classList.add('closing');

        setTimeout(function () {
            alertElement.remove();
        }, 200);
    };

    // Application and Role Selection
    const applicationCheckboxes = document.querySelectorAll('.application-checkbox');
    const roleGroups = document.querySelectorAll('.user-role-group');

    // Mengatur tampilan role berdasarkan aplikasi yang dipilih
    function updateRoleGroups() {

        roleGroups.forEach(function (group) {

            const applicationId = group.dataset.application ||
                group.dataset.applicationId;

            const applicationCheckbox = document.querySelector(
                '.application-checkbox[data-application="' + applicationId + '"], ' +
                '.application-checkbox[data-application-id="' + applicationId + '"]'
            );

            const isSelected = applicationCheckbox && applicationCheckbox.checked;

            group.hidden = !isSelected;

            if (!isSelected) {
                group.querySelectorAll('.role-checkbox').forEach(function (checkbox) {
                    checkbox.checked = false;
                });
            }
        });
    }

    // Menjalankan perubahan ketika aplikasi dipilih
    applicationCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateRoleGroups);
    });

    // Mempertahankan tampilan role ketika halaman pertama kali dibuka
    updateRoleGroups();

    // Delete Warning Modal
    let pendingDeleteForm = null;
    let deleteCountdownInterval = null;

    // Membuka modal peringatan penghapusan
    window.openDeleteWarning = function (form) {

        const modal = document.getElementById('deleteWarningModal');
        const confirmButton = document.getElementById('confirmDeleteButton');
        const countdownText = document.getElementById('deleteCountdown');

        if (!modal || !confirmButton || !countdownText) {
            console.error('Elemen modal penghapusan tidak ditemukan.');
            return;
        }

        if (deleteCountdownInterval) {
            clearInterval(deleteCountdownInterval);
            deleteCountdownInterval = null;
        }

        pendingDeleteForm = form;

        let remainingSeconds = 10;

        confirmButton.disabled = true;

        countdownText.innerHTML = `
            Silakan baca peringatan ini. Tombol konfirmasi tersedia dalam
            <strong>
                <span id="deleteCountdownNumber">${remainingSeconds}</span> detik
            </strong>.
        `;

        modal.classList.add('active');
        document.body.classList.add('modal-open');

        deleteCountdownInterval = setInterval(function () {

            remainingSeconds--;

            const numberElement = document.getElementById('deleteCountdownNumber');

            if (numberElement) {
                numberElement.textContent = remainingSeconds;
            }

            if (remainingSeconds <= 0) {

                clearInterval(deleteCountdownInterval);
                deleteCountdownInterval = null;

                confirmButton.disabled = false;

                countdownText.textContent =
                    'Peringatan telah dibaca. Kamu dapat melanjutkan jika sudah yakin.';
            }

        }, 1000);
    };

    // Menutup modal peringatan penghapusan
    window.closeDeleteWarning = function () {

        const modal = document.getElementById('deleteWarningModal');

        if (deleteCountdownInterval) {
            clearInterval(deleteCountdownInterval);
            deleteCountdownInterval = null;
        }

        if (modal) {
            modal.classList.remove('active');
        }

        document.body.classList.remove('modal-open');

        pendingDeleteForm = null;
    };

    // Melanjutkan penghapusan akun
    window.confirmDeleteUser = function () {

        const confirmButton = document.getElementById('confirmDeleteButton');

        if (!pendingDeleteForm || !confirmButton || confirmButton.disabled) {
            return;
        }

        pendingDeleteForm.submit();
    };

    // Menutup modal penghapusan menggunakan Escape
    document.addEventListener('keydown', function (event) {

        const deleteModal = document.getElementById('deleteWarningModal');

        if (
            event.key === 'Escape' &&
            deleteModal &&
            deleteModal.classList.contains('active')
        ) {
            window.closeDeleteWarning();
        }
    });

    console.log('User JavaScript berhasil dimuat.');

});
