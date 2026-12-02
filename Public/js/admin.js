(function () {
    // Topbar profile dropdown
    var profileMenu = document.getElementById('profileMenu');
    var profileTrigger = document.getElementById('profileTrigger');
    var profileDropdown = document.getElementById('profileDropdown');

    function closeProfileMenu() {
        if (!profileDropdown || !profileTrigger) return;
        profileDropdown.classList.remove('open');
        profileTrigger.setAttribute('aria-expanded', 'false');
    }

    if (profileMenu && profileTrigger && profileDropdown) {
        profileTrigger.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = profileDropdown.classList.toggle('open');
            profileTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!profileMenu.contains(e.target)) {
                closeProfileMenu();
            }
        });
    }

    // Mobile sidebar drawer
    var sidebarToggle = document.getElementById('sidebarToggle');
    var adminSidebar = document.getElementById('adminSidebar');
    var sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function closeSidebar() {
        if (!adminSidebar || !sidebarBackdrop || !sidebarToggle) return;
        adminSidebar.classList.remove('open');
        sidebarBackdrop.classList.remove('open');
        sidebarToggle.setAttribute('aria-expanded', 'false');
    }

    if (sidebarToggle && adminSidebar && sidebarBackdrop) {
        sidebarToggle.addEventListener('click', function () {
            var isOpen = adminSidebar.classList.toggle('open');
            sidebarBackdrop.classList.toggle('open', isOpen);
            sidebarToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        sidebarBackdrop.addEventListener('click', closeSidebar);
    }

    // Toast helper
    var toastTimer = null;
    function toast(message, type) {
        var el = document.getElementById('toast');
        if (!el) return;
        el.textContent = message;
        el.className = 'toast show ' + (type || '');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            el.className = 'toast';
        }, 3000);
    }

    // Modal helpers
    function openModal(modal) {
        if (!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        var firstInput = modal.querySelector('input:not([type="hidden"]):not([readonly]), select, textarea');
        if (firstInput) {
            setTimeout(function () { firstInput.focus(); }, 40);
        }
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('click', function (e) {
        var closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            closeModal(closeBtn.closest('.modal-overlay'));
            return;
        }
        if (e.target.classList && e.target.classList.contains('modal-overlay')) {
            closeModal(e.target);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        closeProfileMenu();
        closeSidebar();
        document.querySelectorAll('.modal-overlay.open').forEach(closeModal);
    });

    // Simple POST request helper
    async function postForm(url, formData) {
        var res = await fetch(url, {
            method: 'POST',
            body: formData || undefined
        });
        return res.json();
    }

    async function deleteRow(url, confirmMessage, fallbackError) {
        if (!confirm(confirmMessage)) return false;

        try {
            var result = await postForm(url);
            if (result.success) {
                toast(result.message || 'Deleted.', 'success');
                setTimeout(function () { window.location.reload(); }, 450);
                return true;
            }
            toast(result.message || fallbackError || 'Delete failed.', 'error');
        } catch (err) {
            toast('Network error while deleting record.', 'error');
        }
        return false;
    }

    // Client-side table filter helper
    function filterRows(tableBody, matchFn, colspan, emptyMessage, countEl, singularLabel, pluralLabel) {
        if (!tableBody) return;

        var rows = tableBody.querySelectorAll('tr[data-row]');
        var visible = 0;

        rows.forEach(function (row) {
            var show = matchFn(row);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (countEl) {
            var singular = singularLabel || 'item';
            var plural = pluralLabel || (singular + 's');
            countEl.textContent = visible + ' ' + (visible === 1 ? singular : plural);
        }

        var noMatchRow = document.getElementById('noMatchRow');
        if (rows.length > 0 && visible === 0) {
            if (!noMatchRow) {
                noMatchRow = document.createElement('tr');
                noMatchRow.id = 'noMatchRow';
                noMatchRow.innerHTML =
                    '<td colspan="' + colspan + '">' +
                    '<div class="empty-state">' +
                    '<i class="fa-solid fa-magnifying-glass"></i>' +
                    '<p>' + (emptyMessage || 'No matching records found.') + '</p>' +
                    '</div></td>';
                tableBody.appendChild(noMatchRow);
            }
        } else if (noMatchRow) {
            noMatchRow.remove();
        }
    }

    window.BakeryUI = {
        toast: toast,
        openModal: openModal,
        closeModal: closeModal,
        postForm: postForm,
        deleteRow: deleteRow,
        filterRows: filterRows
    };
})();
