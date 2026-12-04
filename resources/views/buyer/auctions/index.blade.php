@extends('buyer.auctions.layout')
@section('title', 'Pantauan Lelang Saya')
@section('content')
    <h1>Pantauan Lelang Saya</h1>
    <p class="muted">Lihat posisi tawaran dan hasil lelang yang Anda ikuti.</p>
    <div id="auction-live-content">
        <div class="stats">
            @foreach(['running', 'won', 'lost'] as $key)
                <a href="{{ route('auction.mine.index', ['status' => $key]) }}">{{ $labels[$key] }}<strong>{{ $counts[$key] }}</strong></a>
            @endforeach
        </div>
        <div class="filters">
            @foreach($labels as $key => $label)
                <a class="pill {{ $filter === $key ? 'active' : '' }}" href="{{ route('auction.mine.index', ['status' => $key]) }}">{{ $label }} ({{ $counts[$key] }})</a>
            @endforeach
        </div>
        @forelse($auctions as $auction)
            <section class="card">
                @include('buyer.auctions.summary')
                <div class="actions">
                    <a class="btn" href="{{ route('auction.mine.show', $auction->id) }}">{{ $auction->result_label === 'Menang' ? 'Lihat Hasil Kemenangan' : 'Lihat Detail' }}</a>
                    @if(in_array($auction->result_label, ['Tersalip', 'Tawaran tertinggi'], true) && $auction->listing?->status === 'active' && !$auction->listing->trashed())
                        <a class="btn secondary" href="{{ route('products.show', ['listing' => $auction->listing_id,'from' => 'my-auctions']) }}">{{ $auction->result_label === 'Tersalip' ? 'Naikkan Tawaran' : 'Lihat Lelang' }}</a>
                    @endif
                </div>
            </section>
        @empty
            <section class="card">Belum ada lelang pada kategori ini. <a href="{{ route('dashboard') }}" class="btn secondary">Jelajahi Marketplace</a></section>
        @endforelse
        @include('buyer.auctions.pagination', ['paginator' => $auctions])
    </div>

@endsection
