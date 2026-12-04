@extends('buyer.auctions.layout')
@section('title', 'Detail Lelang Saya')
@section('content')
    <a class="muted" href="{{ route('auction.mine.index') }}">← Kembali ke Lelang Saya</a>
    <h1>Detail Lelang Saya</h1>
    <div id="auction-live-content">
        <section class="card">
            @include('buyer.auctions.summary')
            @if(in_array($auction->result_label, ['Tersalip', 'Tawaran tertinggi'], true) && $auction->listing?->status === 'active' && !$auction->listing->trashed())
                <div class="actions">
                    <a class="btn"
                    href="{{ route('products.show', [
                        'listing' => $auction->listing_id,
                        'from' => 'my-auctions'
                    ]) }}">
                        {{ $auction->result_label === 'Tersalip'
                            ? 'Naikkan Tawaran'
                            : 'Lihat Lelang / Ajukan Bid' }}
                    </a>
                </div>
            @endif
        </section>
        @if($auction->result_label === 'Menang')
            <section class="card">
                <h2>Selamat, Anda memenangkan lelang!</h2>
                @if($order)
                    <p>
                        Harga kemenangan:
                        <strong>
                            Rp{{ number_format($order->item_amount, 0, ',', '.') }}
                        </strong>
                    </p>
                    <p class="muted">
                        Pesanan kemenangan telah dibuat oleh sistem.
                    </p>
                    <div class="actions">
                        <a class="btn"
                        href="{{ route('auction.mine.order', $auction->id) }}">
                            Lihat Pesanan Kemenangan
                        </a>
                    </div>
                @else
                    <p class="note">
                        Data order belum ditemukan.
                        Hubungi pengelola sistem; jangan membuat order ulang.
                    </p>
                @endif
            </section>
        @elseif($auction->result_label === 'Kalah')
            <section class="card"><h2>Lelang telah berakhir</h2><p>Penawaran Anda belum menjadi pemenang. Tidak ada kewajiban pembayaran dari lelang ini.</p><a class="btn secondary" href="{{ route('dashboard') }}">Cari barang lain</a></section>
        @elseif($auction->result_label === 'Menunggu penutupan')
            <p class="note">Waktu lelang habis. Tunggu sistem menyelesaikan penentuan pemenang.</p>
        @endif
        <section class="card">
            <h2>Riwayat Penawaran Saya</h2>
            @forelse($bids as $bid)
                <div class="bid-row"><span>{{ $bid->bid_time->format('d/m/Y H:i:s') }} @if($auction->status === 'closed' && $bid->is_winning) <span class="status win">Pemenang</span> @endif</span><strong>Rp{{ number_format($bid->amount, 0, ',', '.') }}</strong></div>
            @empty
                <p>Belum ada penawaran.</p>
            @endforelse
            @include('buyer.auctions.pagination', ['paginator' => $bids])
        </section>
    </div>
@endsection
