<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
$cartCount = 0;
if (!empty($_SESSION['keranjang_penawaran']) && is_array($_SESSION['keranjang_penawaran'])) {
    foreach ($_SESSION['keranjang_penawaran'] as $cItem) {
        $cartCount += max(1, (int)($cItem['jumlah'] ?? 1));
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top site-navbar" id="siteNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
            <div class="brand-mark">ASU<span>.</span></div>
            <div class="d-none d-sm-flex flex-column">
                <span class="brand-name">CV ANTARA SURYA UTARA</span>
                <small class="brand-sub">Procurement &amp; Event Solutions</small>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3 ms-auto ms-lg-3">
            <button type="button"
                    class="btn btn-cart-trigger position-relative"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#orderCartDrawer"
                    aria-label="Buka Daftar Pesanan">
                <i class="bi bi-bag-check"></i>
                <span class="d-none d-md-inline ms-1">Pesanan</span>
                <span class="cart-badge <?= $cartCount > 0 ? '' : 'd-none' ?>" id="navCartBadge">
                    <?= $cartCount ?>
                </span>
            </button>

            <a class="btn btn-contact d-none d-sm-inline-flex align-items-center <?= $currentPage === 'kontak.php' ? 'active-cta' : '' ?>" href="kontak.php">
                <span>Konsultasi</span>
                <i class="bi bi-arrow-up-right ms-1"></i>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'tentang.php' ? 'active' : '' ?>" href="tentang.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'katalog.php' || $currentPage === 'detail-produk.php') ? 'active' : '' ?>" href="katalog.php">E-Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'portofolio.php' ? 'active' : '' ?>" href="portofolio.php">Portofolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'lacak-penawaran.php' ? 'active' : '' ?>" href="lacak-penawaran.php">Lacak Pesanan</a>
                </li>
                <li class="nav-item d-sm-none mt-2">
                    <a class="btn btn-contact w-100" href="kontak.php">Konsultasi &amp; Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
