<script>
    (function () {
        const clock = document.getElementById('auction-clock');
        const form = document.getElementById('auction-bid-form');
        if (form) {
            const field = document.getElementById('bid-preview');
            const error = document.getElementById('auction-bid-error');
            function showInvalid() {
                if (!field || !error) return;
                if (field.validity.valid) {
                    error.hidden = true;
                    field.removeAttribute('aria-invalid');
                    return;
                }
                const minimum = Number(field.min)
                    .toLocaleString('id-ID');
                error.textContent = field.validity.rangeUnderflow
                    ? 'Masukkan nominal minimal Rp' + minimum + '.'
                    : 'Masukkan nominal rupiah bulat yang valid dalam batas sistem.';
                error.hidden = false;
                field.setAttribute('aria-invalid', 'true');
            }
            if (field && error) {
                field.addEventListener('invalid', showInvalid);
                field.addEventListener('input', showInvalid);
            }
            form.addEventListener('submit', function (event) {
                const button = document.getElementById('auction-bid-button');
                if (button && button.disabled) { event.preventDefault(); return; }
                if (!window.confirm('Kirim penawaran ini? Penawaran yang sah mengikat.')) {
                    event.preventDefault(); return;
                }
                if (button) button.disabled = true;
            });
        }
        if (!clock || !['running', 'scheduled'].includes(clock.dataset.status)) return;
        const started = performance.now();
        const remainingAtLoad = Number(clock.dataset.targetMs) - Number(clock.dataset.serverMs);
        const output = document.getElementById('auction-countdown');
        let timer;
        function updateCountdown() {
            const seconds = Math.max(0, Math.ceil((remainingAtLoad - (performance.now() - started)) / 1000));
            const days = Math.floor(seconds / 86400);
            const hours = Math.floor(seconds % 86400 / 3600);
            const minutes = Math.floor(seconds % 3600 / 60);
            const secs = seconds % 60;
            output.textContent = (days ? days + ' hari ' : '') + [hours, minutes, secs].map(n => String(n).padStart(2, '0')).join(':');
            if (seconds === 0) {
                clearInterval(timer);
                const ended = clock.dataset.status === 'running';
                document.getElementById('auction-clock-label').textContent = ended ? 'Lelang berakhir' : 'Waktu mulai tercapai — muat ulang halaman';
                document.getElementById('auction-state').textContent = ended ? 'Lelang berakhir' : 'Perlu muat ulang';
                const field = document.getElementById('bid-preview');
                if (field) field.disabled = true;
                const button = document.getElementById('auction-bid-button');
                if (button) { button.disabled = true; button.textContent = ended ? 'Lelang Berakhir' : 'Muat ulang halaman'; }
            }
        }
        timer = setInterval(updateCountdown, 1000);
        updateCountdown();
    })();
</script>
