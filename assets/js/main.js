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
    function initReveal(forceVisible) {
        const revealItems = document.querySelectorAll('.reveal:not(.is-visible)');
        if (forceVisible) {
            revealItems.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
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
    }
    initReveal(false);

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

    // 4. Live Catalog Filter & Sort (re-callable after live-sync DOM swap)
    function applyCatalogFilterSort() {
        const catalogSearchInput = document.getElementById('catalogLiveSearch');
        const catalogSortSelect = document.getElementById('catalogSort');
        const catalogGrid = document.getElementById('catalogGrid');
        const catalogTotalEl = document.getElementById('catalogTotalCount');
        const catalogEmptyClient = document.getElementById('catalogClientEmpty');

        if (!catalogGrid || !catalogSearchInput || !catalogSortSelect) return;

        const items = Array.from(catalogGrid.querySelectorAll('[data-catalog-item]'));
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

    const catalogSearchEl = document.getElementById('catalogLiveSearch');
    const catalogSortEl = document.getElementById('catalogSort');
    if (catalogSearchEl && catalogSortEl) {
        catalogSearchEl.addEventListener('input', applyCatalogFilterSort);
        catalogSortEl.addEventListener('change', applyCatalogFilterSort);
    }

    // 5. Quick-View Modal on Catalog
    function bindQuickView() {
        const quickViewModalEl = document.getElementById('quickViewModal');
        if (!quickViewModalEl || !window.bootstrap) return;

        const qvModal = bootstrap.Modal.getOrCreateInstance(quickViewModalEl);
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
            if (btn.dataset.qvBound === '1') return;
            btn.dataset.qvBound = '1';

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
    bindQuickView();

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
    function bindPortfolioCards() {
        const portfolioModalEl = document.getElementById('portfolioModal');
        if (!portfolioModalEl || !window.bootstrap) return;

        const pfModal = bootstrap.Modal.getOrCreateInstance(portfolioModalEl);
        const pfTitle = document.getElementById('pfModalTitle');
        const pfMeta = document.getElementById('pfModalMeta');
        const pfDesc = document.getElementById('pfModalDesc');
        const pfImg = document.getElementById('pfModalImg');
        const pfPlaceholder = document.getElementById('pfModalPlaceholder');

        document.querySelectorAll('[data-portfolio-card]').forEach(function (card) {
            if (card.dataset.pfBound === '1') return;
            card.dataset.pfBound = '1';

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
    bindPortfolioCards();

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

    // 10. Real-time Live Sync (auto-refresh DOM without F5 when admin updates DB)
    const liveSyncMode = document.body.getAttribute('data-live-sync');
    if (liveSyncMode) {
        let currentSignature = null;
        let syncInFlight = false;
        let toastTimer = null;

        function showSyncToast(message) {
            let toast = document.getElementById('liveSyncToast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'liveSyncToast';
                toast.className = 'live-sync-toast';
                toast.innerHTML = '<i class="bi bi-arrow-repeat"></i><span></span>';
                document.body.appendChild(toast);
            }
            toast.querySelector('span').textContent = message;
            toast.classList.add('is-visible');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                toast.classList.remove('is-visible');
            }, 2800);
        }

        function refreshPageRegions() {
            return fetch(window.location.href, { cache: 'no-store' })
                .then(function (res) { return res.text(); })
                .then(function (html) {
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    if (liveSyncMode === 'home') {
                        const mNew = doc.getElementById('homeMetrics');
                        const mCur = document.getElementById('homeMetrics');
                        if (mNew && mCur) mCur.innerHTML = mNew.innerHTML;

                        const dNew = doc.getElementById('homeDynamicSections');
                        const dCur = document.getElementById('homeDynamicSections');
                        if (dNew && dCur) dCur.innerHTML = dNew.innerHTML;

                        initReveal(true);
                        showSyncToast('Beranda diperbarui otomatis');
                    } else if (liveSyncMode === 'catalog') {
                        const pNew = doc.getElementById('catalogFilterPills');
                        const pCur = document.getElementById('catalogFilterPills');
                        if (pNew && pCur) pCur.innerHTML = pNew.innerHTML;

                        const gNew = doc.getElementById('catalogGrid');
                        const gCur = document.getElementById('catalogGrid');
                        if (gNew && gCur) gCur.innerHTML = gNew.innerHTML;

                        const tNew = doc.getElementById('catalogTotalCount');
                        const tCur = document.getElementById('catalogTotalCount');
                        if (tNew && tCur) tCur.textContent = tNew.textContent;

                        bindQuickView();
                        applyCatalogFilterSort();
                        showSyncToast('Katalog diperbarui otomatis');
                    } else if (liveSyncMode === 'portfolio') {
                        const rNew = doc.getElementById('portfolioLiveRegion');
                        const rCur = document.getElementById('portfolioLiveRegion');
                        if (rNew && rCur) rCur.innerHTML = rNew.innerHTML;

                        bindPortfolioCards();
                        initReveal(true);
                        showSyncToast('Portofolio diperbarui otomatis');
                    }
                });
        }

        function checkLiveSync() {
            if (syncInFlight || document.hidden) return;
            syncInFlight = true;

            fetch('api/live-sync.php?_t=' + Date.now(), { cache: 'no-store' })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (!data || !data.signature) return;
                    if (currentSignature === null) {
                        currentSignature = data.signature;
                        return;
                    }
                    if (data.signature !== currentSignature) {
                        currentSignature = data.signature;
                        return refreshPageRegions();
                    }
                })
                .catch(function () {
                    // Diam saat offline sementara; akan dicoba lagi pada interval berikutnya
                })
                .finally(function () {
                    syncInFlight = false;
                });
        }

        checkLiveSync();
        setInterval(checkLiveSync, 4000);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) checkLiveSync();
        });
    }
});
