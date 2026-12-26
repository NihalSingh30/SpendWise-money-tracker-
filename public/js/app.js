// Interaksi sederhana, tanpa framework frontend.
document.addEventListener('DOMContentLoaded', function () {
    const toast = document.querySelector('[data-toast]');
    let toastTimer;

    function showToast(message) {
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
            toast.textContent = '';
        }, 3500);
    }

    // Tombol lihat/sembunyikan kata sandi
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        button.addEventListener('click', function () {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            button.setAttribute('aria-label', button.getAttribute('aria-label').replace(/^\S+/, visible ? 'Sembunyikan' : 'Tampilkan'));
        });
    });

    // Form contoh yang belum menyimpan data. Hapus saat fiturnya dibuat.
    document.querySelectorAll('[data-demo-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const dialog = form.closest('dialog');
            if (dialog) {
                dialog.close();
            }
            showToast('Ini masih contoh, datanya belum disimpan.');
        });
    });

    // Menu samping di layar kecil
    const sidebar = document.querySelector('[data-sidebar]');
    if (sidebar) {
        const menuButton = document.querySelector('[data-sidebar-open]');
        const backdrop = document.querySelector('.sidebar-backdrop');

        function closeSidebar() {
            sidebar.classList.remove('open');
            backdrop.hidden = true;
            menuButton.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        menuButton.addEventListener('click', function () {
            sidebar.classList.add('open');
            backdrop.hidden = false;
            menuButton.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            sidebar.querySelector('.menu-close').focus();
        });
        document.querySelectorAll('[data-sidebar-close]').forEach(function (button) {
            button.addEventListener('click', function () {
                closeSidebar();
                menuButton.focus();
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                closeSidebar();
                menuButton.focus();
            }
        });
        window.matchMedia('(max-width: 760px)').addEventListener('change', closeSidebar);
    }

    // Dialog konfirmasi
    document.querySelectorAll('[data-modal-open]').forEach(function (button) {
        button.addEventListener('click', function () { document.getElementById(button.dataset.modalOpen).showModal(); });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () { button.closest('dialog').close(); });
    });

    // Titik ribuan pada isian rupiah: 25000 menjadi 25.000
    function formatAmount(value) {
        return value.replace(/,.*$/, '').replace(/\D/g, '').replace(/^0+(?=\d)/, '').replace(/\B(?=(\d{3})+$)/g, '.');
    }
    document.querySelectorAll('[data-amount-input]').forEach(function (input) {
        input.addEventListener('input', function () {
            // Posisi kursor dijaga dengan menghitung angka di sebelah kanannya.
            const digitsAfter = input.value.slice(input.selectionStart).replace(/\D/g, '').length;
            input.value = formatAmount(input.value);
            let position = input.value.length;
            for (let left = digitsAfter; left > 0 && position > 0; position--) {
                if (input.value[position - 1] !== '.') { left--; }
            }
            input.setSelectionRange(position, position);
        });
    });

    // Tampilkan hanya bagian form yang sesuai dengan jenis (pengeluaran atau pemasukan)
    document.querySelectorAll('[data-type-form]').forEach(function (form) {
        const selects = Array.from(form.querySelectorAll('select')).map(function (select) {
            return { select: select, groups: Array.from(select.querySelectorAll('optgroup[data-for-type]')) };
        });
        function applyType() {
            const type = new FormData(form).get('type');
            selects.forEach(function (item) {
                const value = item.select.value;
                item.groups.forEach(function (group) {
                    if (group.dataset.forType === type) { item.select.append(group); } else { group.remove(); }
                });
                item.select.value = value;
                if (item.select.selectedIndex < 0) { item.select.selectedIndex = 0; }
            });
            form.querySelectorAll('div[data-for-type]').forEach(function (element) {
                element.hidden = element.dataset.forType !== type;
            });
        }
        form.addEventListener('change', function (event) {
            if (event.target.name === 'type') { applyType(); }
        });
        applyType();
    });

    // Cegah data tersimpan dua kali saat tombol diklik berulang
    document.querySelectorAll('form[method="POST"]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.sent) { event.preventDefault(); }
            form.dataset.sent = 'yes';
        });
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-sent]').forEach(function (form) { delete form.dataset.sent; });
    });
});
