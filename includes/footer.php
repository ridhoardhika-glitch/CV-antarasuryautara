<footer class="footer">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="brand-mark">ASU<span>.</span></div>
                    <div>
                        <h5 class="mb-0 text-white fw-bold">CV ANTARA SURYA UTARA</h5>
                        <small class="text-gold-soft">Professional Services &amp; Procurement Solutions</small>
                    </div>
                </div>
                <p class="footer-desc mb-0">
                    Mitra pengadaan barang, penyelenggaraan acara, dan penyediaan jasa terstruktur
                    untuk perusahaan, instansi pemerintah, dan organisasi.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="footer-title">Navigasi</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="tentang.php">Tentang Kami</a></li>
                    <li><a href="katalog.php">E-Catalog</a></li>
                    <li><a href="portofolio.php">Portofolio</a></li>
                    <li><a href="lacak-penawaran.php">Lacak Pesanan</a></li>
                    <li><a href="kontak.php">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="footer-title">Layanan &amp; Akses</h6>
                <ul class="footer-links">
                    <li><a href="katalog.php?kategori=event-organizer">Event Organizer</a></li>
                    <li><a href="katalog.php?kategori=pengadaan-barang">Pengadaan Barang</a></li>
                    <li><a href="katalog.php?kategori=penyediaan-jasa-lainnya">Penyediaan Jasa Lainnya</a></li>
                    <li><a href="checkout.php">Checkout Daftar Pesanan</a></li>
                    <li><a href="admin/login.php">Portal Admin</a></li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-2">
            <small class="footer-copy">
                &copy; <?= date('Y') ?> CV Antara Surya Utara. All Rights Reserved.
            </small>
            <small class="footer-copy">
                Senin – Jumat, 08.30 – 17.00 WIB
            </small>
        </div>
    </div>
</footer>

<!-- SLIDE-OVER KERANJANG PESANAN / PENAWARAN -->
<div class="offcanvas offcanvas-end order-drawer" tabindex="-1" id="orderCartDrawer" aria-labelledby="orderCartLabel">
    <div class="offcanvas-header border-bottom">
        <div>
            <span class="section-label d-block mb-1">DAFTAR PESANAN</span>
            <h5 class="offcanvas-title fw-bold mb-0" id="orderCartLabel">Keranjang Penawaran</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div id="cartDrawerItems" class="flex-grow-1 overflow-auto pe-1">
            <div class="text-center text-muted py-5">Memuat daftar pesanan...</div>
        </div>

        <div class="border-top pt-3 mt-3" id="cartDrawerFooter">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small">Total Item</span>
                <strong id="cartDrawerQty">0</strong>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small">Estimasi Anggaran</span>
                <strong class="fs-6" style="color:var(--navy-800);" id="cartDrawerTotal">Rp 0</strong>
            </div>
            <div class="d-grid gap-2">
                <a href="checkout.php" class="btn btn-gold" id="cartCheckoutBtn">
                    Lanjut Ajukan Pesanan <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="cartClearBtn">
                    Kosongkan Daftar
                </button>
            </div>
        </div>
    </div>
</div>

<button type="button" class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
</button>
