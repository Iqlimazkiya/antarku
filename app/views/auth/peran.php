<h1 class="h1">Kamu ingin berangkat<br>sebagai siapa?</h1>
<p class="muted">Pilih peranmu. Bisa diubah kapan saja.</p>
<form method="get" action="<?= url('login/penumpang') ?>" id="peranForm" class="stack">
    <label class="role-card">
        <input type="radio" name="peran" value="penumpang" checked>
        <div>
            <div class="role-head"><svg viewBox="0 0 24 24">
                    <path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16" />
                    <rect x="3" y="16" width="18" height="4" rx="1.5" />
                </svg><strong>Penumpang</strong></div>
            <span class="muted">Pesan mobil dan tentukan tarifmu.</span>
        </div>
        <span class="arrow">→</span>
    </label>
    <label class="role-card">
        <input type="radio" name="peran" value="driver">
        <div>
            <div class="role-head"><svg viewBox="0 0 24 24">
                    <path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16" />
                    <rect x="3" y="16" width="18" height="4" rx="1.5" />
                </svg><strong>Driver</strong></div>
            <span class="muted">Terima pesanan, raih penghasilan.</span>
        </div>
        <span class="arrow">→</span>
    </label>
    <button class="btn btn-primary btn-block" id="peranBtn">Lanjut sebagai Penumpang</button>
</form>
<p class="muted small">Partner perjalanan, setiap hari.</p>
<script>
    document.querySelectorAll('#peranForm input[name=peran]').forEach(function(r) {
        r.addEventListener('change', function() {
            document.getElementById('peranForm').action = '<?= url('login/') ?>' + r.value;
            document.getElementById('peranBtn').textContent = 'Lanjut sebagai ' + (r.value === 'driver' ? 'Driver' : 'Penumpang');
        });
    });
</script>