@extends('layouts.seller')

@section('title', 'Kelola Lelang')

@section('styles')
    @include('seller.auctions.styles')
@endsection

@section('content')
<div class="page-title">
    <h1>Kelola Lelang</h1>
    <p>Pantau penawaran, jadwal, dan status lelang milik tokomu.</p>
</div>
@if(session('success'))
    <div class="auction-success" role="status">
        {{ session('success') }}
    </div>
@endif
<div class="stats">
    @foreach(['running', 'ended', 'closed'] as $key)
        <div class="stat-card">
            <div class="stat-icon"><span class="material-symbols-outlined">gavel</span></div>
            <h3>{{ $labels[$key] }}</h3>
            <h2>{{ $counts[$key] }}</h2>
        </div>
    @endforeach
</div>
<section class="card">
    <div class="card-heading">
        <div><h2>Daftar Lelang</h2><p class="auction-meta">Data diperbarui saat halaman dimuat ulang.</p></div>
        <a class="btn" href="{{ route('seller.products.create', ['mode' => 'auction']) }}">Tambah Produk Lelang</a>
    </div>
    <nav class="auction-filters" aria-label="Filter status lelang">
        @foreach($labels as $key => $label)
            <a class="auction-filter {{ $filter === $key ? 'selected' : '' }}" href="{{ route('seller.auctions.index', ['status' => $key]) }}">{{ $label }} ({{ $counts[$key] }})</a>
        @endforeach
    </nav>
    @forelse($auctions as $auction)
        <div class="auction-row">
            @if($auction->listing->primaryImage?->image_path)
                <img class="auction-photo" src="{{ \Illuminate\Support\Facades\Storage::url($auction->listing->primaryImage->image_path) }}" alt="{{ $auction->listing->title }}">
            @else
                <div class="auction-photo"><span class="material-symbols-outlined">inventory_2</span></div>
            @endif
            <div>
                <h3>{{ $auction->listing->title }}</h3>
                <span class="auction-tag {{ $auction->effective_status }}">{{ $labels[$auction->effective_status] }}</span>
                <p>{{ $auction->bids_count }} penawaran · {{ $auction->bids_count ? 'Tawaran tertinggi' : 'Harga pembuka' }}</p>
                <div class="auction-price">Rp{{ number_format($auction->current_price, 0, ',', '.') }}</div>
                @if($auction->effective_status === 'running')
                    <p>Sisa waktu: <span class="auction-clock" data-auction-end="{{ $auction->end_time->getTimestampMs() }}">—</span></p>
                @endif
                <p>Harga pembuka: Rp{{ number_format($auction->start_price, 0, ',', '.') }}</p>
                <p>Durasi jadwal termasuk perpanjangan:{{ (int) ceil(abs($auction->start_time->diffInSeconds($auction->end_time)) / 60) }} menit</p>
                <p>Berakhir:{{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
            </div>
            <a class="btn" href="{{ route('seller.auctions.show', $auction->id) }}">Lihat Detail</a>
        </div>
    @empty
        <div class="empty-state"><span class="material-symbols-outlined">gavel</span><p>Belum ada lelang pada status ini.</p></div>
    @endforelse
    @include('seller.auctions.pagination', ['pages' => $auctions])
</section>
@endsection

@section('scripts')
    @include('seller.auctions.clock')
@endsection
