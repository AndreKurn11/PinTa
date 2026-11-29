{{-- RINGKASAN LELANG --}}
@if (!$auction)
    <div class="auction-clock">Pengaturan lelang belum tersedia untuk produk ini.</div>
@else
    @php
        $auctionLabels = ['scheduled' => 'Belum dimulai', 'running' => 'Sedang berlangsung', 'closed' => 'Lelang berakhir', 'cancelled' => 'Lelang dibatalkan'];
        $clockTarget = $auctionStatus === 'scheduled' ? $auction->start_time : $auction->end_time;
    @endphp
    <div class="auction-clock" id="auction-clock"
         data-status="{{ $auctionStatus }}"
         data-server-ms="{{ $serverNow->getTimestampMs() }}"
         data-target-ms="{{ $clockTarget->getTimestampMs() }}">
        <small id="auction-clock-label">{{ $auctionStatus === 'running' ? 'Waktu tersisa' : ($auctionStatus === 'scheduled' ? 'Menuju waktu mulai' : ($auctionLabels[$auctionStatus] ?? 'Tidak tersedia')) }}</small>
        <strong id="auction-countdown">{{ in_array($auctionStatus, ['running', 'scheduled'], true) ? '--:--:--' : '00:00:00' }}</strong>
        <small>Berakhir: {{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</small>
    </div>
    <div class="auction-prices">
        <div class="auction-tile"><small>Harga pembuka</small><strong>Rp{{ number_format($auction->start_price, 0, ',', '.') }}</strong></div>
        <div class="auction-tile highlight"><small>{{ $recentBids->isEmpty() ? 'Harga saat ini' : 'Tawaran tertinggi' }}</small><strong>Rp{{ number_format($recentBids->first()?->amount ?? $auction->current_price, 0, ',', '.') }}</strong></div>
    </div>
    <div class="spec-table">
        <div class="spec-row"><span>Status lelang</span><strong id="auction-state">{{ $auctionLabels[$auctionStatus] ?? 'Tidak tersedia' }}</strong></div>
        <div class="spec-row"><span>Penawaran masuk</span><strong>{{ $bidCount }}</strong></div>
        <div class="spec-row"><span>Minimal kenaikan</span><strong>Rp{{ number_format($auction->min_increment, 0, ',', '.') }}</strong></div>
        @if ($auctionStatus === 'running')
            <div class="spec-row"><span>Minimal bid berikutnya</span><strong>Rp{{ number_format($minimumBid, 0, ',', '.') }}</strong></div>
        @endif
    </div>
    @if ($auctionStatus === 'running')
        @auth
            @if (auth()->id() != $product->seller_id && auth()->user()->hasRole('pembeli') && auth()->user()->status === 'active')
                <div class="auction-bid-preview">
                    <label for="bid-preview">Nominal Tawaran Anda (Rp)</label>
                    <input id="bid-preview" type="number" value="{{ $minimumBid }}" disabled>
                    <p class="detail-note">Pengiriman penawaran akan diaktifkan pada tahap 3.</p>
                </div>
            @endif
        @endauth
    @endif
    <p class="detail-note">Pemenang ditentukan dari penawaran sah tertinggi setelah lelang berakhir. Data penawaran diperbarui saat halaman dimuat ulang.</p>
@endif
