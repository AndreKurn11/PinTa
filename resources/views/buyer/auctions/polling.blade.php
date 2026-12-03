<script>
(() => {

    const region = document.getElementById('auction-live-content');
    const status = document.getElementById('auction-poll-status');

    if (!region || !status) return;

    const interval = 5000;

    let stopped = false;
    let timer;
    let controller;

    async function refresh() {

        if (stopped) return;

        try {

            // Jangan mengganti elemen yang sedang digunakan melalui keyboard.
            if (document.hidden ||
                region.contains(document.activeElement)) return;

            controller = new AbortController();

            const timeout = setTimeout(() => controller.abort(), 15000);

            const response = await fetch(window.location.href, {

                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { Accept: 'text/html' },
                signal: controller.signal,

            }).finally(() => clearTimeout(timeout));

            if (response.redirected ||
                [401, 403, 404].includes(response.status)) {

                stopped = true;

                status.textContent =
                    'Pantauan dihentikan. Muat ulang halaman untuk memeriksa akses Anda.';

                return;
            }

            if (!response.ok) {
                throw new Error('Gagal mengambil data.');
            }

            const html = await response.text();

            const page = new DOMParser()
                .parseFromString(html, 'text/html');

            const next = page.getElementById('auction-live-content');

            if (!next) {
                throw new Error('Bagian pantauan tidak ditemukan.');
            }

            if (!document.hidden &&
                !region.contains(document.activeElement)) {

                if (region.innerHTML !== next.innerHTML) {
                    region.innerHTML = next.innerHTML;
                }

                status.textContent =
                    'Pantauan otomatis aktif (setiap 5 detik).';
            }

        } catch (error) {

            if (!stopped) {

                status.textContent =
                    'Pembaruan gagal. Data terakhir dipertahankan; akan mencoba lagi.';

            }

        } finally {

            if (!stopped) {
                timer = setTimeout(refresh, interval);
            }

        }
    }

    status.textContent =
        'Pantauan otomatis aktif (setiap 5 detik).';

    timer = setTimeout(refresh, interval);

    window.addEventListener('pagehide', () => {

        stopped = true;

        clearTimeout(timer);

        controller?.abort();

    });

    window.addEventListener('pageshow', event => {

        if (event.persisted) {
            window.location.reload();
        }

    });

})();
</script>