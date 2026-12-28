<?php
$company = $profile['display_name'] ?? 'Jember Mart';
$favicon = jm_media_url('logo', $profile['logo_key'] ?? null) ?? base_url('assets/images/jember-mart-icon.png');
$isIndexable = in_array($activePage, ['home', 'promos', 'about', 'services', 'vendor', 'privacy'], true) && empty($isHomepagePreview);
$vendorOpen = config(\Config\VendorPortal::class)->open;
$description = jm_meta_text($metaDescription ?? match ($activePage) {
    'promos' => 'Promo ' . $company . ' yang sedang berlangsung, lengkap dengan periode dan rinciannya.',
    'services' => 'Layanan ' . $company . ($vendorOpen ? ' dan panduan empat tahap pengajuan vendor.' : ' untuk kebutuhan belanja Anda.'),
    'vendor' => 'UMKM yang sudah bekerja sama dengan ' . $company . ($vendorOpen ? ', pendaftaran mitra baru, dan cek status pengajuan.' : '.'),
    'about' => 'Profil, lokasi cabang, dan kontak ' . $company . '.',
    'privacy' => 'Data yang diterima website ' . $company . ' dan cara data itu digunakan.',
    default => trim($profile['description'] ?? '') ?: 'Kategori produk, promo, dan lokasi ' . $company . '.',
});
$shareImage = $metaImage ?? jm_media_url('logo', $profile['logo_key'] ?? null) ?? base_url('assets/images/ritel-ilustrasi.webp');
?>
<!doctype html>
<html lang="id"<?= ! empty($isHomepagePreview) ? ' class="homepage-preview-document"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#b91830">
    <title><?= esc($pageTitle) ?> | <?= esc($company) ?></title>
    <?php if ($isIndexable): ?>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
    <link rel="canonical" href="<?= esc(current_url(), 'attr') ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="<?= esc($company, 'attr') ?>">
    <meta property="og:title" content="<?= esc($pageTitle . ' | ' . $company, 'attr') ?>">
    <meta property="og:description" content="<?= esc($description, 'attr') ?>">
    <meta property="og:url" content="<?= esc(current_url(), 'attr') ?>">
    <meta property="og:image" content="<?= esc($shareImage, 'attr') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <?php endif ?>
    <?php if ($isIndexable && $activePage === 'home'): ?><script type="application/ld+json"><?= jm_organization_json($profile ?? []) ?></script><?php endif ?>
    <link rel="icon" href="<?= esc($favicon, 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap-5.3.9/bootstrap.min.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/vendor/bootstrap-icons-1.13.2/bootstrap-icons.min.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/public.css?v=' . filemtime(FCPATH . 'assets/css/public.css')), 'attr') ?>">
    <?php if ($activePage === 'promos'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/promo-carousel.css?v=' . filemtime(FCPATH . 'assets/css/promo-carousel.css')), 'attr') ?>"><script src="<?= esc(base_url('assets/js/promo-text-animation.js?v=' . filemtime(FCPATH . 'assets/js/promo-text-animation.js')), 'attr') ?>" defer></script><script src="<?= esc(base_url('assets/js/promo-carousel.js?v=' . filemtime(FCPATH . 'assets/js/promo-carousel.js')), 'attr') ?>" defer></script><?php endif ?>
    <?php if ($activePage === 'home'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/promo-card.css?v=' . filemtime(FCPATH . 'assets/css/promo-card.css')), 'attr') ?>"><?php endif ?>
    <?php if ($activePage === 'home'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/product-cards.css?v=' . filemtime(FCPATH . 'assets/css/product-cards.css')), 'attr') ?>"><link rel="stylesheet" href="<?= esc(base_url('assets/css/promo-products.css?v=' . filemtime(FCPATH . 'assets/css/promo-products.css')), 'attr') ?>"><?php if (empty($isHomepagePreview)): ?><script src="<?= esc(base_url('assets/js/product-cards.js?v=' . filemtime(FCPATH . 'assets/js/product-cards.js')), 'attr') ?>" defer></script><?php endif ?><?php endif ?>
    <?php if ($activePage === 'promos'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/active-promos.css?v=' . filemtime(FCPATH . 'assets/css/active-promos.css')), 'attr') ?>"><script src="<?= esc(base_url('assets/js/active-promos.js?v=' . filemtime(FCPATH . 'assets/js/active-promos.js')), 'attr') ?>" defer></script><link rel="stylesheet" href="<?= esc(base_url('assets/css/promo-products.css?v=' . filemtime(FCPATH . 'assets/css/promo-products.css')), 'attr') ?>"><script src="<?= esc(base_url('assets/js/promo-filter.js?v=' . filemtime(FCPATH . 'assets/js/promo-filter.js')), 'attr') ?>" defer></script><?php endif ?>
    <?php if (empty($isHomepagePreview)): ?><script src="<?= esc(base_url('assets/js/public.js?v=' . filemtime(FCPATH . 'assets/js/public.js')), 'attr') ?>" defer></script><?php endif ?>
    <?php if ($activePage === 'services' && $vendorOpen && empty($isHomepagePreview)): ?><script src="<?= esc(base_url('assets/js/vendor-guide.js?v=' . filemtime(FCPATH . 'assets/js/vendor-guide.js')), 'attr') ?>" defer></script><?php endif ?>
    <?php if ($activePage === 'services'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/services-list.css?v=' . filemtime(FCPATH . 'assets/css/services-list.css')), 'attr') ?>"><?php if (empty($isHomepagePreview)): ?><script src="<?= esc(base_url('assets/js/services-list.js?v=' . filemtime(FCPATH . 'assets/js/services-list.js')), 'attr') ?>" defer></script><?php endif ?><?php endif ?>
    <?php if (in_array($activePage, ['vendor', 'status', 'services', 'receipt'], true)): ?>
        <link rel="stylesheet" href="<?= esc(base_url('assets/css/vendor.css?v=' . filemtime(FCPATH . 'assets/css/vendor.css')), 'attr') ?>">
        <script src="<?= esc(base_url('assets/js/vendor.js?v=' . filemtime(FCPATH . 'assets/js/vendor.js')), 'attr') ?>" defer></script>
    <?php endif ?>
</head>
<body class="public-site page-<?= esc($activePage, 'attr') ?>"<?= empty($formPage) ? '' : ' data-form-page="' . esc($formPage, 'attr') . '"' ?>>
    <a class="skip-link" href="#main-content">Ke konten utama</a>
    <?= $this->include('Public/Components/navbar') ?>
    <main id="main-content" tabindex="-1">
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('Public/Components/footer') ?>
</body>
</html>
