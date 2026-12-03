
document.addEventListener('DOMContentLoaded', function () {

    // Success Popup
    const popup = document.getElementById('assignmentSuccessPopup');
    const closePopupButton = document.getElementById('closeAssignmentPopup');
    const popupMessage = document.getElementById('assignmentPopupMessage');

    function closeAssignmentPopup() {
        if (!popup) return;

        popup.classList.remove('show');
        popup.setAttribute('aria-hidden', 'true');
    }

    if (popup) {
        const successMessage = popup.dataset.message;

        if (successMessage) {
            if (popupMessage) {
                popupMessage.textContent = successMessage;
            }

            requestAnimationFrame(function () {
                popup.classList.add('show');
                popup.setAttribute('aria-hidden', 'false');
            });
        }

        if (closePopupButton) {
            closePopupButton.addEventListener('click', closeAssignmentPopup);
        }

        popup.addEventListener('click', function (event) {
            if (event.target === popup) {
                closeAssignmentPopup();
            }
        });
    }

    // Permission Selection
    const selectAllPermissions = document.getElementById('selectAllPermissions');
    const permissionCheckboxes = document.querySelectorAll('.assignment-permission-checkbox');
    const selectedPermissionCount = document.getElementById('selectedPermissionCount');

    function updatePermissionCount() {
        if (!selectedPermissionCount) return;

        const checkedCount = document.querySelectorAll(
            '.assignment-permission-checkbox:checked'
        ).length;

        selectedPermissionCount.textContent = checkedCount + ' dipilih';

        if (selectAllPermissions) {
            selectAllPermissions.checked =
                permissionCheckboxes.length > 0 &&
                checkedCount === permissionCheckboxes.length;

            selectAllPermissions.indeterminate =
                checkedCount > 0 &&
                checkedCount < permissionCheckboxes.length;
        }
    }

    if (selectAllPermissions) {
        selectAllPermissions.addEventListener('change', function () {
            permissionCheckboxes.forEach(function (checkbox) {
                checkbox.checked = selectAllPermissions.checked;
            });

            updatePermissionCount();
        });
    }

    permissionCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updatePermissionCount);
    });

    updatePermissionCount();

    // User Assignment Selection
    const selectAllUsers = document.getElementById('selectAllUsers');
    const userCheckboxes = document.querySelectorAll('.assignment-user-checkbox');
    const selectedUserCount = document.getElementById('selectedUserCount');

    function updateUserCount() {
        if (!selectedUserCount) return;

        const checkedCount = document.querySelectorAll(
            '.assignment-user-checkbox:checked'
        ).length;

        selectedUserCount.textContent = checkedCount + ' dipilih';

        if (selectAllUsers) {
            selectAllUsers.checked =
                userCheckboxes.length > 0 &&
                checkedCount === userCheckboxes.length;

            selectAllUsers.indeterminate =
                checkedCount > 0 &&
                checkedCount < userCheckboxes.length;
        }
    }

    if (selectAllUsers) {
        selectAllUsers.addEventListener('change', function () {
            userCheckboxes.forEach(function (checkbox) {
                checkbox.checked = selectAllUsers.checked;
            });

            updateUserCount();
        });
    }

    userCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateUserCount);
    });

    updateUserCount();

});
