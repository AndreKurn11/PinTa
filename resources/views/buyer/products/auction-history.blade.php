{{-- RIWAYAT PENAWARAN --}}
<section class="detail-card auction-history">
    <h2>Riwayat Penawaran</h2>
    <p class="detail-note">{{ $bidCount }} penawaran masuk · Maksimal 10 penawaran tertinggi</p>
    @forelse ($recentBids as $bid)
        <div class="auction-bid-row">
            <div>
                <strong>{{ auth()->id() === (int) $bid->bidder_id ? 'Anda' : 'Peserta •••' }}</strong>
                <small>{{ $bid->bid_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</small>
            </div>
            <div class="{{ $loop->first ? 'auction-leading' : '' }}">
                Rp{{ number_format($bid->amount, 0, ',', '.') }}
                @if ($loop->first)<small>Tertinggi</small>@endif
            </div>
        </div>
    @empty
        <p class="detail-note">Belum ada penawaran masuk.</p>
    @endforelse
</section>
