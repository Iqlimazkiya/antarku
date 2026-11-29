<h1 class="h1">Buat akun baru</h1>
<p class="muted">Daftar untuk memulai perjalananmu.</p>
<form method="post" action="<?= url('daftar') ?>" class="stack">
    <?= csrf_field() ?>
    <div class="field"><label for="nama">Nama</label>
        <input class="input" id="nama" name="nama" value="<?= old('nama') ?>" autocomplete="name" required>
    </div>
    <div class="field"><label for="email">Email</label>
        <input class="input" type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com" autocomplete="email" required>
    </div>
    <div class="field"><label for="telp">No.Telp</label>
        <input class="input" type="tel" id="telp" name="no_telp" value="<?= old('no_telp') ?>" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
    </div>
    <div class="field"><label for="password">Password</label>
        <input class="input" type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
        <small class="muted">Minimal 8 karakter.</small>
    </div>
    <button class="btn btn-primary btn-block">Daftar Sekarang</button>
</form>
<p class="center muted">Sudah punya akun? <a class="link" href="<?= url('login/penumpang') ?>">Masuk di sini</a></p>
<p class="muted small">Dengan masuk, kamu menyetujui Syarat Layanan dan Kebijakan Privasi ANTARKU.</p>