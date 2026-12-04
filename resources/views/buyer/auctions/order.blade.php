@extends('buyer.auctions.layout')

@section('title', 'Pesanan Kemenangan')

@section('content')

    <a class="muted"
       href="{{ route('auction.mine.show', $auction->id) }}">

        ← Kembali ke Hasil Lelang

    </a>

    <h1>Pesanan Kemenangan</h1>

    @php
        $statusLabels = [
            'awaiting_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'shipped' => 'Sedang Dikirim',
            'delivered' => 'Sudah Diterima',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'disputed' => 'Dalam Sengketa',
        ];
    @endphp

    <section class="card">

        <span class="status win">
            Menang Lelang
        </span>

        <h2>
            {{ $auction->listing?->title ?? 'Produk tidak tersedia' }}
        </h2>

        <div class="bid-row">
            <span>Kode order</span>
            <strong>{{ $order->order_code }}</strong>
        </div>

        <div class="bid-row">
            <span>Harga akhir</span>
            <strong>
                Rp{{ number_format($order->item_amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Fee platform</span>
            <strong>
                Rp{{ number_format($order->platform_fee_amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Total kewajiban</span>
            <strong>
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Status order</span>
            <strong>
                {{ $statusLabels[$order->status] ?? $order->status }}
            </strong>
        </div>

        @if($order->status === 'awaiting_payment')

            <p class="note">
                Order sudah dibuat.
                Pembayaran akan tersedia setelah modul
                transaksi diintegrasikan.
            </p>

        @endif

        <h2>Informasi Pengiriman</h2>

        <div class="bid-row">
            <span>Nama penerima</span>
            <strong>
                {{ $order->recipient_name ?: 'Belum diisi' }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Nomor telepon</span>
            <strong>
                {{ $order->recipient_phone ?: 'Belum diisi' }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Alamat</span>
            <strong>
                {{ $order->delivery_address ?: 'Belum diisi' }}
            </strong>
        </div>

        <div class="bid-row">
            <span>Catatan</span>
            <strong>
                {{ $order->notes ?: 'Tidak ada catatan' }}
            </strong>
        </div>

        <div class="actions">

            <a class="btn"
               href="{{ route('orders.index', ['order' => $order->id]) }}">

                Lihat di Pesanan Saya

            </a>

            <a class="btn secondary"
               href="{{ route('dashboard') }}">

                Kembali ke Marketplace

            </a>

        </div>

    </section>

@endsection
