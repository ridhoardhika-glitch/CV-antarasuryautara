document.addEventListener('DOMContentLoaded', function () {
    // 1. Navbar scroll state & Back-to-top button
    const navbar = document.getElementById('siteNavbar');
    const backToTop = document.getElementById('backToTop');

    function handleScroll() {
        const y = window.scrollY || window.pageYOffset;
        if (navbar) {
            navbar.classList.toggle('is-scrolled', y > 24);
        }
        if (backToTop) {
            backToTop.classList.toggle('is-visible', y > 360);
        }
    }
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });

    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Scroll reveal (IntersectionObserver)
    const revealItems = document.querySelectorAll('.reveal');
    if (revealItems.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealItems.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    // 3. Homepage Interactive Service Switcher
    const serviceTabs = document.querySelectorAll('[data-service-tab]');
    const previewTitle = document.getElementById('servicePreviewTitle');
    const previewDesc = document.getElementById('servicePreviewDesc');
    const previewLink = document.getElementById('servicePreviewLink');

    if (serviceTabs.length > 0 && previewTitle && previewDesc && previewLink) {
        serviceTabs.forEach(function (btn) {
            btn.addEventListener('click', function () {
                serviceTabs.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');

                previewTitle.textContent = btn.getAttribute('data-title') || '';
                previewDesc.textContent = btn.getAttribute('data-desc') || '';
                previewLink.setAttribute('href', btn.getAttribute('data-href') || 'katalog.php');
            });
        });
    }

    // 4. Live Catalog Filter & Sort (client-side refinement on loaded items)
    const catalogSearchInput = document.getElementById('catalogLiveSearch');
    const catalogSortSelect = document.getElementById('catalogSort');
    const catalogGrid = document.getElementById('catalogGrid');
    const catalogTotalEl = document.getElementById('catalogTotalCount');
    const catalogEmptyClient = document.getElementById('catalogClientEmpty');

    if (catalogGrid && catalogSearchInput && catalogSortSelect) {
        const items = Array.from(catalogGrid.querySelectorAll('[data-catalog-item]'));

        function updateCatalogView() {
            const q = catalogSearchInput.value.trim().toLowerCase();
            const sortVal = catalogSortSelect.value;

            const sorted = items.slice().sort(function (a, b) {
                if (sortVal === 'harga-asc') {
                    return parseFloat(a.dataset.harga) - parseFloat(b.dataset.harga);
                }
                if (sortVal === 'harga-desc') {
                    return parseFloat(b.dataset.harga) - parseFloat(a.dataset.harga);
                }
                if (sortVal === 'nama-asc') {
                    return (a.dataset.nama || '').localeCompare(b.dataset.nama || '');
                }
                return parseInt(a.dataset.order, 10) - parseInt(b.dataset.order, 10);
            });

            let visibleCount = 0;
            sorted.forEach(function (card) {
                const hay = (card.dataset.search || '').toLowerCase();
                const match = q === '' || hay.indexOf(q) !== -1;
                card.style.display = match ? '' : 'none';
                if (match) visibleCount++;
                catalogGrid.appendChild(card);
            });

            if (catalogTotalEl) {
                catalogTotalEl.textContent = visibleCount + ' Produk / Layanan';
            }
            if (catalogEmptyClient) {
                catalogEmptyClient.classList.toggle('d-none', visibleCount > 0 || items.length === 0);
            }
        }

        catalogSearchInput.addEventListener('input', updateCatalogView);
        catalogSortSelect.addEventListener('change', updateCatalogView);
    }

    // 5. Quick-View Modal on Catalog
    const quickViewModalEl = document.getElementById('quickViewModal');
    if (quickViewModalEl && window.bootstrap) {
        const qvModal = new bootstrap.Modal(quickViewModalEl);
        const qvTitle = document.getElementById('qvTitle');
        const qvCategory = document.getElementById('qvCategory');
        const qvPrice = document.getElementById('qvPrice');
        const qvDesc = document.getElementById('qvDesc');
        const qvSpec = document.getElementById('qvSpec');
        const qvSpecWrap = document.getElementById('qvSpecWrap');
        const qvImg = document.getElementById('qvImg');
        const qvPlaceholder = document.getElementById('qvPlaceholder');
        const qvLink = document.getElementById('qvLink');

        document.querySelectorAll('[data-quick-view]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                qvTitle.textContent = btn.dataset.nama || '';
                qvCategory.textContent = btn.dataset.kategori || '';
                qvPrice.textContent = btn.dataset.hargaText || 'Hubungi Kami';
                qvDesc.textContent = btn.dataset.deskripsi || 'Belum ada deskripsi tambahan.';
                qvLink.setAttribute('href', btn.dataset.url || 'katalog.php');

                const spec = (btn.dataset.spesifikasi || '').trim();
                if (spec !== '') {
                    qvSpec.textContent = spec;
                    qvSpecWrap.classList.remove('d-none');
                } else {
                    qvSpecWrap.classList.add('d-none');
                }

                const imgSrc = btn.dataset.gambar || '';
                if (imgSrc !== '') {
                    qvImg.src = imgSrc;
                    qvImg.alt = btn.dataset.nama || '';
                    qvImg.classList.remove('d-none');
                    qvPlaceholder.classList.add('d-none');
                } else {
                    qvImg.classList.add('d-none');
                    qvPlaceholder.classList.remove('d-none');
                }

                qvModal.show();
            });
        });
    }

    // 6. Quantity Stepper & Live Estimate on Detail Produk
    const qtyInput = document.getElementById('qtyInput');
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const qtyEstimateEl = document.getElementById('qtyEstimate');

    if (qtyInput && qtyMinus && qtyPlus) {
        const unitPrice = parseFloat(qtyInput.dataset.unitPrice || '0');

        function syncEstimate() {
            let val = parseInt(qtyInput.value, 10);
            if (isNaN(val) || val < 1) val = 1;
            qtyInput.value = val;

            if (qtyEstimateEl && unitPrice > 0) {
                const total = unitPrice * val;
                qtyEstimateEl.textContent = 'Estimasi: Rp ' + total.toLocaleString('id-ID');
            }
        }

        qtyMinus.addEventListener('click', function () {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
            syncEstimate();
        });
        qtyPlus.addEventListener('click', function () {
            qtyInput.value = (parseInt(qtyInput.value, 10) || 1) + 1;
            syncEstimate();
        });
        qtyInput.addEventListener('input', syncEstimate);
        syncEstimate();
    }

    // 7. Copy Quotation Code Button
    const copyCodeBtn = document.getElementById('copyQuoteCodeBtn');
    if (copyCodeBtn && navigator.clipboard) {
        copyCodeBtn.addEventListener('click', function () {
            const code = copyCodeBtn.dataset.code || '';
            if (!code) return;
            navigator.clipboard.writeText(code).then(function () {
                const orig = copyCodeBtn.innerHTML;
                copyCodeBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
                setTimeout(function () { copyCodeBtn.innerHTML = orig; }, 1800);
            });
        });
    }

    // 8. Portfolio Lightbox Modal
    const portfolioModalEl = document.getElementById('portfolioModal');
    if (portfolioModalEl && window.bootstrap) {
        const pfModal = new bootstrap.Modal(portfolioModalEl);
        const pfTitle = document.getElementById('pfModalTitle');
        const pfMeta = document.getElementById('pfModalMeta');
        const pfDesc = document.getElementById('pfModalDesc');
        const pfImg = document.getElementById('pfModalImg');
        const pfPlaceholder = document.getElementById('pfModalPlaceholder');

        document.querySelectorAll('[data-portfolio-card]').forEach(function (card) {
            card.addEventListener('click', function () {
                pfTitle.textContent = card.dataset.judul || '';
                pfMeta.textContent = card.dataset.meta || '';
                pfDesc.textContent = card.dataset.deskripsi || 'Tidak ada deskripsi tambahan.';

                const imgSrc = card.dataset.gambar || '';
                if (imgSrc !== '') {
                    pfImg.src = imgSrc;
                    pfImg.alt = card.dataset.judul || '';
                    pfImg.classList.remove('d-none');
                    pfPlaceholder.classList.add('d-none');
                } else {
                    pfImg.classList.add('d-none');
                    pfPlaceholder.classList.remove('d-none');
                }

                pfModal.show();
            });
        });
    }

    // 9. About Page Interactive Process Workflow
    const processBtns = document.querySelectorAll('[data-process-step]');
    const processTitle = document.getElementById('processDetailTitle');
    const processDesc = document.getElementById('processDetailDesc');
    const processOutput = document.getElementById('processDetailOutput');

    if (processBtns.length > 0 && processTitle && processDesc && processOutput) {
        processBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                processBtns.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                processTitle.textContent = btn.dataset.title || '';
                processDesc.textContent = btn.dataset.desc || '';
                processOutput.textContent = btn.dataset.output || '';
            });
        });
    }
});
