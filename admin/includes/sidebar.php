<?php
$adminDepth = $adminDepth ?? 1; // 1 = admin/*.php, 2 = admin/<module>/*.php
$baseAdmin = $adminDepth === 2 ? '../' : '';
$baseRoot = $adminDepth === 2 ? '../../' : '../';
$activeMenu = $activeMenu ?? '';

$pendingPenawaranCount = 0;
if (isset($conn)) {
    $resPending = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penawaran WHERE status = 'baru'");
    if ($resPending) {
        $pendingPenawaranCount = (int)mysqli_fetch_assoc($resPending)['total'];
    }
}
?>
<aside class="col-md-3 col-lg-2 admin-sidebar">
    <div class="sidebar-brand d-flex justify-content-between align-items-center">
        <div>
            <h3>ASU<span>.</span></h3>
            <small>ADMIN PANEL</small>
        </div>
        <button class="btn btn-sm btn-outline-light d-md-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#adminSidebarMenu"
                aria-label="Toggle menu">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="collapse d-md-block" id="adminSidebarMenu">
        <div class="sidebar-section-label">Menu Utama</div>

        <a href="<?= $baseAdmin ?>dashboard.php" class="menu-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            <span class="menu-left"><i class="bi bi-grid-1x2"></i>Dashboard</span>
        </a>

        <a href="<?= $baseAdmin ?>produk/index.php" class="menu-link <?= $activeMenu === 'produk' ? 'active' : '' ?>">
            <span class="menu-left"><i class="bi bi-box-seam"></i>Produk &amp; Jasa</span>
        </a>

        <a href="<?= $baseAdmin ?>kategori/index.php" class="menu-link <?= $activeMenu === 'kategori' ? 'active' : '' ?>">
            <span class="menu-left"><i class="bi bi-tags"></i>Kategori</span>
        </a>

        <a href="<?= $baseAdmin ?>penawaran/index.php" class="menu-link <?= $activeMenu === 'penawaran' ? 'active' : '' ?>">
            <span class="menu-left"><i class="bi bi-inbox"></i>Pesanan &amp; Penawaran</span>
            <?php if ($pendingPenawaranCount > 0): ?>
                <span class="menu-badge"><?= $pendingPenawaranCount ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= $baseAdmin ?>portofolio/index.php" class="menu-link <?= $activeMenu === 'portofolio' ? 'active' : '' ?>">
            <span class="menu-left"><i class="bi bi-images"></i>Portofolio</span>
        </a>

        <div class="sidebar-section-label mt-2">Tautan</div>

        <a href="<?= $baseRoot ?>index.php" target="_blank" class="menu-link">
            <span class="menu-left"><i class="bi bi-globe2"></i>Lihat Web Customer</span>
            <i class="bi bi-box-arrow-up-right small"></i>
        </a>

        <a href="<?= $baseAdmin ?>logout.php" class="menu-link text-danger-emphasis">
            <span class="menu-left"><i class="bi bi-box-arrow-left"></i>Logout</span>
        </a>
    </div>
</aside>
