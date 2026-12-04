{{-- KONFIGURASI KHUSUS LELANG --}}
<div id="auction-config" class="grid" style="margin-top:18px;padding:16px;border:1px solid #ead6ae;border-radius:14px;background:#fff8e8" @if(!$auctionCreate) hidden @endif>
    <div class="field full">
        <strong style="color:#a66a12">Pengaturan Lelang</strong>
        <small class="help">Harga produk di atas menjadi harga pembuka. Lelang dimulai saat produk diposting.</small>
    </div>
    <div class="field">
        <label for="min_increment">Minimal Kenaikan Tawaran (Rp)</label>
        <input type="number" name="min_increment" id="min_increment" min="1" max="99999999" step="1" value="{{ old('min_increment', 1000) }}">
    </div>
    <div class="field">
        <label for="auction_duration">Durasi Lelang</label>
        <select name="auction_duration" id="auction_duration">
            @foreach([1, 3, 7] as $days)
                <option value="{{ $days }}" @selected((int) old('auction_duration', 1) === $days)>{{ $days }} Hari</option>
            @endforeach
        </select>
    </div>
</div>
<style>
    .product-create #auction-config[hidden] { display: none; }
</style>
<script>
(function () {
    const mode = document.getElementById('sale_mode');
    const config = document.getElementById('auction-config');
    const price = document.getElementById('price');
    const label = document.querySelector('label[for="price"]');
    const heading = document.getElementById('product-form-title');
    const submit = document.getElementById('product-submit-label');
    const editing = @json($isEdit);
    const originalMax = price.getAttribute('max');
    function updateAuctionFields() {
        const auction = mode.value === 'auction';
        config.hidden = !auction;
        config.querySelectorAll('input, select').forEach(function (field) {
            field.disabled = !auction;
            field.required = auction;
        });
        label.textContent = auction ? 'Harga Awal Lelang (Rp)' : 'Harga Produk (Rp)';
        price.required = auction || mode.value === 'direct';
        price.min = auction ? '1' : '0';
        price.step = auction ? '1' : '0.01';
        if (auction) {
            price.max = '99999999';
        } else if (originalMax === null) {
            price.removeAttribute('max');
        } else {
            price.max = originalMax;
        }
        if (!editing) {
            heading.textContent = auction
                ? 'Tambah Produk Lelang'
                : 'Posting Produk';
            submit.textContent = auction
                ? 'Posting Produk Lelang'
                : 'Simpan Produk';
        }
    }
    mode.addEventListener('change', updateAuctionFields);
    updateAuctionFields();
})();
</script>
