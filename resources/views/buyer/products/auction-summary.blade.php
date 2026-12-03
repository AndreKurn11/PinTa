{{-- RINGKASAN LELANG --}}
@if (session('auction_success'))
    <div class="auction-feedback success" role="status">{{ session('auction_success') }}</div>
@endif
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
                <form id="auction-bid-form" class="auction-bid-preview" method="POST"
                      action="{{ route('auction.bids.store', $product->id) }}">
                    @csrf

                    <input type="hidden"
                        name="from"
                        value="{{ request()->query('from') === 'my-auctions' || old('from') === 'my-auctions' ? 'my-auctions' : '' }}">

                    <label for="bid-preview">
                        Nominal Tawaran Anda (Rp)
                    </label>
                    <div class="auction-numeric">
                        <span aria-hidden="true">Rp</span>
                        <input id="bid-preview"
                            name="amount"
                            type="number"
                            min="{{ $minimumBid }}"
                            max="9999999999"
                            step="1"
                            value="{{ old('amount', $minimumBid) }}"
                            required
                            aria-describedby="auction-bid-help auction-bid-error"
                            @if ($errors->has('amount'))
                                aria-invalid="true"
                            @endif>
                    </div>
                    <div id="auction-bid-error"
                        class="auction-feedback error"
                        role="alert"
                        @if (!$errors->has('amount')) hidden @endif>
                        {{ $errors->first('amount') }}
                    </div>
                    <p class="detail-note" id="auction-bid-help">
                        Nominal minimal Rp{{ number_format($minimumBid, 0, ',', '.') }}.
                        Pastikan nominal benar sebelum mengirim.
                    </p>
                    <p class="detail-note">Tawaran sah dalam 2 menit terakhir memperpanjang lelang 5 menit.</p>
                </form>
            @endif
        @endauth
    @endif

    @if ($errors->has('amount') &&
        !(
            $auctionStatus === 'running'
            && auth()->check()
            && auth()->id() != $product->seller_id
            && auth()->user()->hasRole('pembeli')
            && auth()->user()->status === 'active'
        ))

        <div class="auction-feedback error" role="alert">

            {{ $errors->first('amount') }}

        </div>

    @endif

    <p class="detail-note">Pemenang ditentukan dari penawaran sah tertinggi setelah lelang berakhir. Data penawaran diperbarui saat halaman dimuat ulang.</p>
@endif
