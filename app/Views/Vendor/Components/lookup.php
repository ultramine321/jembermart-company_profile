<form class="vendor-panel vendor-lookup" action="<?= esc(url_to('vendor.status'), 'attr') ?>" method="post" data-vendor-form<?= $error !== null ? ' aria-describedby="tracking-error"' : '' ?>>
    <?= csrf_field() ?>
    <div class="vendor-field">
        <label class="form-label" for="tracking-registration">Nomor registrasi</label>
        <input class="form-control" id="tracking-registration" name="registration_number" type="text" maxlength="40" value="<?= esc($inputs['registration_number'], 'attr') ?>" autocapitalize="characters" spellcheck="false" required>
    </div>
    <div class="vendor-field">
        <label class="form-label" for="tracking-email">Email terdaftar</label>
        <input class="form-control" id="tracking-email" name="email" type="email" maxlength="254" value="<?= esc($inputs['email'], 'attr') ?>" autocomplete="email" required>
    </div>
    <button class="btn jm-btn jm-btn-primary" type="submit">Cari pengajuan</button>
</form>
