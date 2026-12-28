<?= $this->extend('Layouts/public') ?>
<?= $this->section('content') ?>
<?php $company = $profile['display_name'] ?? 'Jember Mart'; ?>
<section class="blend-hero partner-hero" aria-labelledby="partner-heading">
    <div class="hero-copy">
        <h1 id="partner-heading">Kemitraan UMKM</h1>
        <p class="hero-lead">Kenali UMKM yang sudah bekerja sama dengan <?= esc($company) ?><?= $portal->open ? ', atau ajukan produk Anda untuk menjadi mitra berikutnya' : '' ?>.</p>
        <?php if ($portal->open): ?>
        <div class="button-row">
            <a class="btn jm-btn jm-btn-primary" href="#daftar-mitra"><?= $hasDraft ? 'Lanjutkan draf' : 'Daftar jadi mitra' ?></a>
            <a class="btn jm-btn jm-btn-secondary" href="#cek-status">Cek status pengajuan</a>
        </div>
        <?php endif ?>
    </div>
</section>

<?php if ($notice = session()->getFlashdata('vendor_notice')): ?>
    <div class="jm-container partner-notice"><p class="vendor-notice" role="status"><?= esc($notice) ?></p></div>
<?php endif ?>

<section class="jm-section" id="umkm-mitra" aria-labelledby="partner-list-heading">
    <div class="jm-container">
        <h2 id="partner-list-heading" class="section-title">UMKM yang Sudah Bekerja Sama</h2>
        <?php if ($partners === []): ?>
            <p class="empty-state">Daftar UMKM mitra sedang dilengkapi.</p>
        <?php else: ?>
            <ul class="partner-grid">
                <?php foreach ($partners as $partner): ?>
                    <?php $logo = jm_media_url('bagian', $partner['image_key']); ?>
                    <li class="partner-item">
                        <span class="partner-logo">
                            <?php if ($logo !== null): ?><img src="<?= esc($logo, 'attr') ?>" alt="" width="300" height="300" loading="lazy"><?php else: ?><span aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($partner['title'], 0, 1))) ?></span><?php endif ?>
                        </span>
                        <div>
                            <h3><?= esc($partner['title']) ?></h3>
                            <?php if (! empty($partner['body'])): ?><p><?= esc($partner['body']) ?></p><?php endif ?>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</section>

<?php if ($portal->open): ?>
<section class="jm-section section-soft" id="daftar-mitra" aria-labelledby="partner-apply-heading">
    <div class="jm-container">
        <h2 id="partner-apply-heading" class="section-title">Daftar Jadi Mitra</h2>
        <div class="vendor-intro-grid">
            <section aria-labelledby="alur-heading">
                <h3 id="alur-heading" class="vendor-section-title">Alur Pengajuan</h3>
                <ol class="vendor-intro-steps">
                    <li><div><h4>Identitas perusahaan</h4><p>Isi informasi usaha dan kontak penanggung jawab.</p></div></li>
                    <li><div><h4>Informasi produk</h4><p>Masukkan penawaran, harga, kapasitas pasokan, dan foto.</p></div></li>
                    <li><div><h4>Dokumen persyaratan</h4><p>Unggah KTP penanggung jawab serta dokumen usaha yang tersedia.</p></div></li>
                    <li><div><h4>Review dan kirim</h4><p>Periksa data dan simpan nomor registrasi setelah pengajuan dikirim.</p></div></li>
                </ol>
            </section>
            <section class="vendor-panel vendor-start-panel" aria-labelledby="mulai-heading">
                <h3 id="mulai-heading" class="vendor-section-title"><?= $hasDraft ? 'Draf Pengajuan' : 'Siapkan Dokumen' ?></h3>
                <?php if ($hasDraft): ?>
                    <p>Anda dapat melanjutkan pengisian dari tahap yang terakhir dibuka.</p>
                <?php else: ?>
                    <ul class="vendor-check-list">
                        <li>KTP penanggung jawab</li>
                        <li>Satu foto untuk setiap penawaran</li>
                        <li>NIB, NPWP, profil perusahaan, dan sertifikat jika tersedia</li>
                    </ul>
                <?php endif ?>
                <p class="vendor-hint">Draf tersimpan di peramban ini dan terhapus setelah <?= (int) ($portal->draftLifetime / 3600) ?> jam tanpa aktivitas, atau paling lama <?= (int) ($portal->draftMaxLifetime / 3600) ?> jam sejak dimulai.</p>
                <form action="<?= esc(url_to('vendor.start'), 'attr') ?>" method="post" data-vendor-form>
                    <?= csrf_field() ?>
                    <div class="vendor-extra-field" aria-hidden="true"><label>Kosongkan kolom ini <input type="text" name="situs_tambahan" value="" tabindex="-1" autocomplete="off"></label></div>
                    <button class="btn jm-btn jm-btn-primary" type="submit"><?= $hasDraft ? 'Lanjutkan draf' : 'Mulai pengajuan' ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>
                <?php if ($hasReceipt): ?><a class="text-link" href="<?= esc(url_to('vendor.success'), 'attr') ?>">Lihat pengajuan terakhir</a><?php endif ?>
                <?php if ($hasDraft || $hasReceipt) { require APPPATH . 'Views/Vendor/Components/forget.php'; } ?>
            </section>
        </div>
    </div>
</section>

<section class="jm-section" id="cek-status" aria-labelledby="partner-status-heading">
    <div class="jm-container">
        <h2 id="partner-status-heading" class="section-title">Cek Status Pengajuan</h2>
        <p class="partner-status-lead">Masukkan nomor registrasi dan email yang dipakai saat mengajukan.</p>
        <?= $this->include('Vendor/Components/lookup') ?>
    </div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
