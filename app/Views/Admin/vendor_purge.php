<?= $this->extend('Layouts/admin') ?>
<?= $this->section('dashboard') ?>
<header class="admin-heading"><h1>Hapus permanen pengajuan vendor</h1></header>
<?= $this->setVar('guide', \Config\AdminGuide::deletion('purge', 'Hapus permanen'))->include('Admin/Components/page_guide') ?>
<section class="admin-panel"><h2><?= esc($company['name']) ?></h2><p class="mb-2"><?= esc($application['registration_number']) ?></p>
    <p>Data perusahaan, produk, <?= count($documents) ?> berkas (termasuk KTP dan versi lama), serta riwayat pengajuan ini akan dihapus dari website. <strong>Tindakan ini tidak dapat dibatalkan.</strong> Aktivitas Admin hanya menyimpan nomor registrasinya.</p>
    <form method="post" action="<?= esc(site_url('admin/pengajuan-vendor/hapus-permanen/' . $application['id']), 'attr') ?>" class="admin-edit-form" data-admin-submit>
        <?= csrf_field() ?><input type="hidden" name="version" value="<?= (int) $application['version'] ?>">
        <?php if ($error !== null): ?><p class="admin-error" id="purge-error" role="alert"><?= esc($error) ?></p><?php endif ?>
        <label class="admin-check"><input type="checkbox" name="confirm" value="1" required<?= $error !== null ? ' aria-invalid="true" aria-describedby="purge-error"' : '' ?>> Saya mengerti data dan dokumen ini tidak dapat dikembalikan.</label>
        <div class="admin-actions"><button class="btn jm-btn jm-btn-primary" type="submit">Hapus permanen</button><a class="btn jm-btn jm-btn-secondary" href="<?= esc(url_to('admin.vendor.detail', $application['id']), 'attr') ?>">Batal</a></div>
    </form>
</section>
<?= $this->endSection() ?>
