@extends('layouts.seller')

@section('title', 'Detail Lelang')

@section('styles')
    @include('seller.auctions.styles')
@endsection

@section('content')
@php
    $orderLabels = [
        'awaiting_payment' => 'Menunggu Pembayaran',
        'paid' => 'Sudah Dibayar',
        'shipped' => 'Sedang Dikirim',
        'delivered' => 'Sudah Diterima',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'disputed' => 'Dalam Sengketa',
    ];
    $labels = ['running' => 'Berlangsung', 'scheduled' => 'Terjadwal', 'ended' => 'Menunggu penutupan', 'closed' => 'Ditutup', 'cancelled' => 'Dibatalkan'];
@endphp
<div class="page-title">
    <a class="auction-meta" href="{{ route('seller.auctions.index') }}">← Kembali ke Kelola Lelang</a>
    <h1>
        {{ $status === 'closed'
            ? 'Hasil Lelang'
            : 'Informasi Lelang' }}
    </h1>
    <h2>{{ $auction->listing->title }}</h2>
    <p>Detail lelang #{{ $auction->id }} · <span class="auction-tag {{ $status }}">{{ $labels[$status] }}</span></p>
</div>
<div class="stats">
    <div class="stat-card"><h3>{{ $status === 'closed' && $auction->winner_id
    ? 'Harga kemenangan'
    : ($highest
        ? 'Tawaran tertinggi'
        : 'Harga pembuka') }}</h3><h2 class="auction-price">Rp{{ number_format($auction->current_price, 0, ',', '.') }}</h2></div>
    <div class="stat-card"><h3>Jumlah Penawaran</h3><h2>{{ $auction->bids_count }}</h2></div>
    <div class="stat-card"><h3>Peserta Unik</h3><h2>{{ $participants }}</h2></div>
</div>
<section class="card">
    <div class="card-heading"><h2>Informasi Lelang</h2><a class="btn" href="{{ route('seller.auctions.show', $auction->id) }}">Muat Ulang</a></div>
    <div class="store-details">
        <div class="detail-item"><div class="detail-label">Harga Pembuka</div><div class="detail-value">Rp{{ number_format($auction->start_price, 0, ',', '.') }}</div></div>
        <div class="detail-item"><div class="detail-label">Minimal Kenaikan</div><div class="detail-value">Rp{{ number_format($auction->min_increment, 0, ',', '.') }}</div></div>
        <div class="detail-item"><div class="detail-label">Mulai</div><div class="detail-value">{{ $auction->start_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</div></div>
        <div class="detail-item"><div class="detail-label">Berakhir</div><div class="detail-value">{{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</div></div>
        <div class="detail-item"><div class="detail-label">Penawar Tertinggi Saat Ini</div><div class="detail-value">{{ $highest?->bidder?->name ?? 'Belum ada' }}</div></div>
        <div class="detail-item"><div class="detail-label">Pemenang Final</div><div class="detail-value">{{ $auction->winner?->name ?? ($status === 'closed' ? 'Tidak ada pemenang' : 'Belum ditentukan') }}</div></div>
    </div>
    @if($status === 'running')
        <div class="auction-note">Waktu tersisa: <span class="auction-clock" data-auction-end="{{ $auction->end_time->getTimestampMs() }}">—</span><br>Anti-sniper: bid sah dalam 2 menit terakhir memperpanjang waktu 5 menit. Muat ulang untuk mendapatkan jadwal terbaru.</div>
    @elseif($status === 'ended')
        <div class="auction-note">Waktu lelang habis. Menunggu proses penutupan otomatis oleh sistem. Penawar tertinggi belum menjadi pemenang final.</div>
    @elseif($status === 'closed')
        <div class="auction-note">
            @if($auction->winner_id)
                Pemenang final:
                {{ $auction->winner?->name ?? 'Pengguna tidak tersedia' }}.
                <br>
                @if($order ?? null)
                    Order {{ $order->order_code }}
                    · {{ $orderLabels[$order->status] ?? $order->status }}
                    <br>
                    Total:
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                @else
                    Order belum ditemukan. Hubungi admin.
                @endif
            @else
                Tidak ada penawaran sah. Sistem menutup lelang tanpa membuat order.
            @endif
        </div>
    @elseif($status === 'cancelled')
        <div class="auction-note">
            Lelang dibatalkan.
            Periksa status pesanan apabila tersedia.

        </div>
    @endif
</section>
<section class="card">
    <h2>Riwayat Penawaran</h2>
    <p>Diurutkan berdasarkan nominal tertinggi. Identitas hanya terlihat oleh penjual pemilik lelang.</p>
    <div class="auction-table-wrap">
        <table class="auction-table">
            <thead><tr><th>Peserta</th><th>Nominal</th><th>Waktu Bid</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($bids as $bid)
                    <tr>
                        <td>{{ $bid->bidder?->name ?? 'Pengguna tidak tersedia' }}</td>
                        <td>Rp{{ number_format($bid->amount, 0, ',', '.') }}</td>
                        <td{{ $bid->bid_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIBd></td>
                        <td>{{ $bid->is_winning ? 'Pemenang' : ($highest?->id === $bid->id ? 'Tertinggi' : 'Penawaran') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada penawaran masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('seller.auctions.pagination', ['pages' => $bids])
</section>
@endsection

@section('scripts')
    @include('seller.auctions.clock')
@endsection
