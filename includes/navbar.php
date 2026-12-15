<?php
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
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

        <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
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
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a class="btn btn-contact <?= $currentPage === 'kontak.php' ? 'active-cta' : '' ?>" href="kontak.php">
                        <span>Ajukan Penawaran</span>
                        <i class="bi bi-arrow-up-right ms-1"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
