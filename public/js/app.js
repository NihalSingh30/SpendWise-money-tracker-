// Interaksi sederhana, tanpa framework frontend.
document.addEventListener('DOMContentLoaded', function () {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!reducedMotion.matches) {
        const rupiahCounters = Array.from(document.querySelectorAll('[data-count-rupiah]'));
        if (rupiahCounters.length) {
            const numberFormat = new Intl.NumberFormat('id-ID');
            const counters = rupiahCounters.map(function (element) {
                const finalValue = element.textContent.trim();
                const accessibleValue = document.createElement('span');
                accessibleValue.className = 'sr-only';
                accessibleValue.textContent = finalValue;

                const visualValue = document.createElement('span');
                visualValue.setAttribute('aria-hidden', 'true');
                visualValue.textContent = 'Rp0';
                element.replaceChildren(accessibleValue, visualValue);

                return { element, visualValue, finalValue, amount: Number(element.dataset.countRupiah) };
            });

            const startedAt = performance.now();
            function countUp(now) {
                const progress = Math.min(1, Math.max(0, (now - startedAt) / 760));
                if (progress === 1 || reducedMotion.matches) {
                    counters.forEach(({ element, finalValue }) => { element.textContent = finalValue; });
                    return;
                }

                const easedProgress = 1 - (1 - progress) ** 3;
                counters.forEach(({ visualValue, amount }) => {
                    visualValue.textContent = 'Rp' + numberFormat.format(Math.round(amount * easedProgress));
                });
                requestAnimationFrame(countUp);
            }

            requestAnimationFrame(countUp);
        }

        if ('IntersectionObserver' in window) {
            const chartObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        if (!reducedMotion.matches) {
                            entry.target.classList.add('chart-animated');
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('.chart-plot, .daily-chart').forEach((plot) => chartObserver.observe(plot));
        }
    }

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

    document.querySelectorAll('[data-password-toggle]').forEach(function (passwordToggle) {
        const passwordInput = document.getElementById(passwordToggle.getAttribute('aria-controls'));
        const fieldName = passwordInput.id === 'password-confirmation' ? 'konfirmasi kata sandi' : 'kata sandi';
        passwordToggle.addEventListener('click', function () {
            const visible = passwordInput.type === 'password';
            passwordInput.type = visible ? 'text' : 'password';
            passwordToggle.textContent = visible ? 'Sembunyikan' : 'Lihat';
            passwordToggle.setAttribute('aria-pressed', String(visible));
            passwordToggle.setAttribute('aria-label', (visible ? 'Sembunyikan ' : 'Tampilkan ') + fieldName);
        });
    });

    document.querySelectorAll('[data-demo-link]').forEach(function (button) {
        button.addEventListener('click', function () {
            showToast('Fitur ini belum tersedia di versi contoh.');
        });
    });

    document.querySelectorAll('[data-budget-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            showToast('Form demo selesai. Perubahan anggaran belum disimpan.');
        });
    });

    const transactionList = document.querySelector('[data-transactions]');
    if (transactionList) {
        const search = transactionList.querySelector('[data-transaction-search]');
        const filters = transactionList.querySelectorAll('[data-transaction-filter]');
        const categoryFilter = transactionList.querySelector('[data-transaction-category]');
        const dateFilter = transactionList.querySelector('[data-transaction-date]');
        const sort = transactionList.querySelector('[data-transaction-sort]');
        const tableScroll = transactionList.querySelector('.table-scroll');
        const tableBody = tableScroll.querySelector('tbody');
        const rows = Array.from(tableBody.rows);
        const emptyState = transactionList.querySelector('[data-transaction-empty]');
        const count = transactionList.querySelector('[data-transaction-count]');
        let selectedType = 'all';

        function filterTransactions() {
            const query = search.value.trim().toLocaleLowerCase('id-ID');
            let visibleCount = 0;

            rows.forEach(function (row) {
                const matchesType = selectedType === 'all' || row.dataset.transactionType === selectedType;
                const searchableText = row.querySelector('.transaction-name').textContent;
                const matchesQuery = searchableText.toLocaleLowerCase('id-ID').includes(query);
                const matchesCategory = !categoryFilter.value || row.dataset.category === categoryFilter.value;
                const matchesDate = !dateFilter.value || row.dataset.date === dateFilter.value;
                row.hidden = !(matchesType && matchesQuery && matchesCategory && matchesDate);
                if (!row.hidden) {
                    visibleCount++;
                }
            });

            tableScroll.hidden = visibleCount === 0;
            emptyState.hidden = visibleCount > 0;
            count.textContent = visibleCount + ' transaksi ditemukan.';
        }

        search.addEventListener('input', filterTransactions);
        categoryFilter.addEventListener('input', filterTransactions);
        dateFilter.addEventListener('change', filterTransactions);
        sort.addEventListener('change', function () {
            const compare = {
                latest: (first, second) => second.dataset.date.localeCompare(first.dataset.date),
                oldest: (first, second) => first.dataset.date.localeCompare(second.dataset.date),
                highest: (first, second) => Number(second.dataset.amount) - Number(first.dataset.amount),
                lowest: (first, second) => Number(first.dataset.amount) - Number(second.dataset.amount)
            };
            tableBody.append(...rows.slice().sort(compare[sort.value]));
        });
        filters.forEach(function (button) {
            button.addEventListener('click', function () {
                selectedType = button.dataset.transactionFilter;
                filters.forEach(function (filter) {
                    filter.setAttribute('aria-pressed', String(filter === button));
                });
                filterTransactions();
            });
        });
    }

    const purchaseForm = document.querySelector('[data-purchase-form]');
    if (purchaseForm) {
        const remainingBudget = Number(purchaseForm.dataset.remainingBudget);
        const remainingDays = Number(purchaseForm.dataset.remainingDays);
        const dailyLimit = Math.floor(Math.max(remainingBudget, 0) / remainingDays);
        const result = document.querySelector('[data-purchase-result]');
        const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
        const percentage = new Intl.NumberFormat('id-ID', { style: 'percent', maximumFractionDigits: 1 });

        purchaseForm.addEventListener('input', function () {
            result.hidden = true;
        });
        purchaseForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const price = purchaseForm.elements.price.valueAsNumber;
            const newBudget = remainingBudget - price;
            const newDailyLimit = Math.floor(Math.max(newBudget, 0) / remainingDays);
            let status = 'Dalam batas belanja harian';
            let tone = 'safe';

            if (remainingBudget <= 0 || newBudget < 0) {
                status = 'Melebihi sisa anggaran';
                tone = 'over';
            } else if (price > dailyLimit) {
                status = 'Melebihi batas harian';
                tone = 'caution';
            }

            result.querySelector('[data-purchase-item]').textContent = purchaseForm.elements.namedItem('item').value.trim();
            result.querySelector('[data-purchase-status]').textContent = status;
            result.querySelector('[data-purchase-impact]').textContent = remainingBudget > 0 ? percentage.format(price / remainingBudget) : '—';
            result.querySelector('[data-purchase-budget]').textContent = rupiah.format(newBudget);
            result.querySelector('[data-purchase-daily]').textContent = rupiah.format(newDailyLimit);
            result.dataset.tone = tone;
            result.hidden = false;
        });
    }

    const profileForm = document.querySelector('[data-profile-form]');
    if (profileForm) {
        profileForm.addEventListener('submit', function (event) {
            event.preventDefault();
            showToast('Perubahan profil belum disimpan di versi contoh.');
        });
    }

    const passwordForm = document.querySelector('[data-password-form]');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const password = passwordForm.querySelector('[name="new_password"]');
            const confirmation = passwordForm.querySelector('[name="new_password_confirmation"]');

            if (password.value !== confirmation.value) {
                confirmation.setCustomValidity('Konfirmasi kata sandi belum cocok.');
                confirmation.reportValidity();
                confirmation.addEventListener('input', function () {
                    confirmation.setCustomValidity('');
                }, { once: true });
                return;
            }

            showToast('Kata sandi belum diubah di versi contoh.');
            passwordForm.reset();
        });
    }

    const profilePhoto = document.querySelector('[data-profile-photo]');
    const profileAvatar = document.querySelector('[data-profile-avatar]');
    if (profilePhoto && profileAvatar) {
        let photoPreviewUrl;
        profilePhoto.addEventListener('change', function () {
            const file = profilePhoto.files[0];
            if (!file) {
                return;
            }
            if (!file.type.startsWith('image/')) {
                profilePhoto.value = '';
                showToast('Pilih file gambar untuk foto profil.');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                profilePhoto.value = '';
                showToast('Ukuran foto maksimal 5 MB.');
                return;
            }

            if (photoPreviewUrl) {
                URL.revokeObjectURL(photoPreviewUrl);
            }
            photoPreviewUrl = URL.createObjectURL(file);
            profileAvatar.replaceChildren();
            const image = document.createElement('img');
            image.src = photoPreviewUrl;
            image.alt = 'Pratinjau foto profil';
            profileAvatar.append(image);
        });
    }

    const sidebar = document.querySelector('[data-sidebar]');
    const menuButton = document.querySelector('[data-sidebar-open]');
    const workspace = document.querySelector('.workspace');
    const mobileScreen = window.matchMedia('(max-width: 840px)');

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebar.inert = mobileScreen.matches;
        workspace.inert = false;
        menuButton.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    if (sidebar) {
        sidebar.inert = mobileScreen.matches;
        menuButton.addEventListener('click', function () {
            sidebar.inert = false;
            sidebar.classList.add('open');
            workspace.inert = true;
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
        document.querySelectorAll('.main-nav a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (mobileScreen.matches) {
                    closeSidebar();
                    const destination = new URL(link.href);
                    if (destination.pathname === location.pathname && destination.hash) {
                        document.getElementById(destination.hash.slice(1))?.focus({ preventScroll: true });
                    }
                }
            });
        });
        mobileScreen.addEventListener('change', closeSidebar);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                closeSidebar();
                menuButton.focus();
            }
        });
    }

    const alertClose = document.querySelector('[data-alert-close]');
    if (alertClose) {
        alertClose.addEventListener('click', function () {
            alertClose.closest('.budget-alert').remove();
        });
    }

    const modal = document.querySelector('[data-modal]');
    if (modal) {
        const openButton = document.querySelector('[data-modal-open]');
        const form = modal.querySelector('[data-transaction-form]');
        const category = form.elements.category;
        const incomeCategory = category.querySelector('[data-income-category]');

        function updateCategories() {
            const isIncome = form.elements.type.value === 'income';
            incomeCategory.disabled = !isIncome;
            incomeCategory.hidden = !isIncome;
            Array.from(category.options).slice(1, -1).forEach(function (option) {
                option.disabled = isIncome;
                option.hidden = isIncome;
            });
            category.value = isIncome ? incomeCategory.value : '';
        }

        modal.querySelector('.transaction-type').addEventListener('change', updateCategories);
        openButton.addEventListener('click', function () {
            modal.showModal();
            document.body.style.overflow = 'hidden';
        });
        document.querySelectorAll('[data-modal-close]').forEach(function (button) {
            button.addEventListener('click', function () { modal.close(); });
        });
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                const bounds = modal.getBoundingClientRect();
                if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
                    modal.close();
                }
            }
        });
        modal.addEventListener('close', function () {
            document.body.style.overflow = '';
            openButton.focus();
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            modal.close();
            showToast('Form contoh selesai. Transaksi belum disimpan.');
            form.reset();
            updateCategories();
        });
    }
});
