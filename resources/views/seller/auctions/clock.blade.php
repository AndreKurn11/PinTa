<script>
    (() => {
        const clocks = document.querySelectorAll('[data-auction-end]');
        const serverTime = @json($serverNow->getTimestampMs());
        const loadedAt = performance.now();
        function updateClocks() {
            const now = serverTime + performance.now() - loadedAt;
            clocks.forEach(clock => {
                const seconds = Math.max(0, Math.ceil((Number(clock.dataset.auctionEnd) - now) / 1000));
                const h = Math.floor(seconds / 3600);
                const m = Math.floor(seconds % 3600 / 60);
                const s = seconds % 60;
                clock.textContent = seconds ? [h, m, s].map(n => String(n).padStart(2, '0')).join(':') : 'Waktu habis — muat ulang';
            });
        }
        updateClocks();
        if (clocks.length) setInterval(updateClocks, 1000);
    })();
</script>
