// Interaksi sederhana, tanpa framework frontend.
document.addEventListener('DOMContentLoaded', function () {
    // Notifikasi hilang sendiri. Waktunya berhenti selama kursor atau fokus ada di atasnya.
    document.querySelectorAll('[data-toast]').forEach(function (toast) {
        let timer;
        function hide() {
            toast.classList.add('toast--hide');
            setTimeout(function () { toast.remove(); }, 250);
        }
        function start() {
            clearTimeout(timer);
            timer = setTimeout(hide, Number(toast.dataset.toast) * 1000);
        }
        function pause() { clearTimeout(timer); }
        toast.addEventListener('pointerenter', pause);
        toast.addEventListener('pointerleave', start);
        toast.addEventListener('focusin', pause);
        toast.addEventListener('focusout', start);
        toast.querySelector('[data-toast-close]').addEventListener('click', hide);
        start();
    });

    // Mode terang dan gelap. Pilihannya diingat di browser ini.
    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
        function updateLabel() {
            const label = 'Ganti ke mode ' + (document.documentElement.dataset.theme === 'dark' ? 'terang' : 'gelap');
            button.setAttribute('aria-label', label);
            button.title = label;
        }
        button.addEventListener('click', function () {
            const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = theme;
            try { localStorage.setItem('theme', theme); } catch (error) {}
            updateLabel();
        });
        updateLabel();
    });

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

    // Filter transaksi ditutup dulu di layar kecil
    const filter = document.querySelector('[data-filter]');
    if (filter && window.matchMedia('(max-width: 760px)').matches) { filter.open = false; }

    // Dialog konfirmasi
    document.querySelectorAll('[data-modal-open]').forEach(function (button) {
        button.addEventListener('click', function () { document.getElementById(button.dataset.modalOpen).showModal(); });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function (button) {
        button.addEventListener('click', function () { button.closest('dialog').close(); });
    });

    // Angka lengkap grafik muncul di bawahnya saat batang diarahkan atau disentuh
    document.querySelectorAll('[data-chart]').forEach(function (chart) {
        const readout = chart.querySelector('[data-chart-readout]');
        chart.querySelectorAll('[data-chart-text]').forEach(function (bar) {
            bar.addEventListener('pointerenter', function () {
                chart.querySelectorAll('.active').forEach(function (other) { other.classList.remove('active'); });
                bar.classList.add('active');
                readout.textContent = bar.dataset.chartText;
            });
        });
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

    // Isian form disimpan sementara saat user pergi membuat kategori, lalu dikembalikan.
    // Dihapus kalau user ternyata membuka halaman lain.
    const draft = JSON.parse(sessionStorage.getItem('draft') || 'null');
    if (draft && draft.path === location.pathname) {
        const hasNewCategory = new URLSearchParams(location.search).has('category');
        draft.fields.forEach(function ([name, value]) {
            if (hasNewCategory && (name === 'type' || name === 'category_id')) { return; }
            document.querySelectorAll('.content form [name="' + name + '"]').forEach(function (input) {
                if (input.type === 'radio') { input.checked = input.value === value; } else { input.value = value; }
            });
        });
    }
    if (draft && !document.querySelector('input[name="from"][type="hidden"]')) { sessionStorage.removeItem('draft'); }
    document.querySelectorAll('[data-keep-draft]').forEach(function (link) {
        link.addEventListener('click', function () {
            const data = new FormData(link.closest('form'));
            const fields = Array.from(data).filter(function ([name]) { return name[0] !== '_'; });
            sessionStorage.setItem('draft', JSON.stringify({ path: location.pathname, fields: fields }));
            if (data.get('type')) {
                const url = new URL(link.href);
                url.searchParams.set('type', data.get('type'));
                link.href = url;
            }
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
