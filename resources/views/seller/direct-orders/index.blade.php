@extends('layouts.seller')

@section('title', 'Pengajuan COD')

@section('styles')
<style>
    .cod-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin: 18px 0;
    }

    .cod-filter {
        padding: 9px 14px;
        border: 1px solid var(--line);
        border-radius: 999px;
        color: var(--muted);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        background: white;
    }

    .cod-filter.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .cod-row {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        gap: 15px;
        align-items: center;
        padding: 18px 0;
        border-top: 1px solid var(--line);
    }

    .cod-photo {
        width: 76px;
        height: 76px;
        border-radius: 12px;
        object-fit: cover;
        background: #f4f0ed;
    }

    .cod-row h3 {
        font-size: 14px;
        margin: 6px 0;
        overflow-wrap: anywhere;
    }

    .cod-row p {
        font-size: 11px;
        color: var(--muted);
        margin: 4px 0;
        overflow-wrap: anywhere;
    }

    .cod-tag {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 10px;
        font-weight: 800;
    }

    .cod-tag.approved {
        background: var(--green-bg);
        color: var(--green);
    }

    .cod-tag.rejected {
        background: var(--red-bg);
        color: var(--red);
    }

    .cod-price {
        font-weight: 800;
        color: var(--primary);
    }

    .cod-date {
        font-size: 11px;
        color: var(--muted);
        margin-top: 5px;
    }

    .cod-empty {
        padding: 35px 15px;
        text-align: center;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .cod-empty .material-symbols-outlined {
        display: block;
        font-size: 38px;
        margin-bottom: 8px;
        color: #b9a99c;
    }

    .cod-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        font-size: 11px;
    }

    .cod-pagination a {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
    }

    .cod-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .cod-action-form {
        margin-top: 12px;
    }

    .cod-btn {
        border: 0;
        border-radius: 8px;
        padding: 9px 13px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .cod-btn-approve {
        color: white;
        background: var(--green);
    }

    .cod-btn-approve:hover {
        opacity: .9;
    }

    .cod-btn-reject {
        color: white;
        background: var(--red);
    }

    .cod-reject-form {
        width: 100%;
        margin-top: 8px;
    }

    .cod-reject-form textarea {
        width: 100%;
        min-height: 65px;
        padding: 10px;
        border: 1px solid var(--line);
        border-radius: 9px;
        font: inherit;
        font-size: 11px;
        resize: vertical;
    }

    .cod-decision-info {
        margin-top: 10px;
        padding: 10px;
        border-radius: 9px;
        background: #f8f6f3;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    @media(max-width: 600px) {
        .cod-row {
            grid-template-columns: 60px minmax(0, 1fr);
        }

        .cod-photo {
            width: 60px;
            height: 60px;
        }
    }
</style>
@endsection

@section('content')

@php
    $labels = [
        'pending_seller_approval' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $totalOrders = $counts->sum();
@endphp

<div class="page-title">
    <h1>Pengajuan COD</h1>
    <p>
        Periksa permintaan pembelian langsung dengan metode bayar saat bertemu
        dari para pembeli.
    </p>
</div>

@if(session('success'))
    <div class="card" style="color:var(--green);padding:14px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="color:var(--red);padding:14px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<section class="card">

    <div class="card-heading">
        <div>
            <h2>Daftar Pengajuan</h2>
            <p>Periksa lokasi dan jadwal pertemuan yang diajukan pembeli.</p>
        </div>

        <span class="cod-tag">
            {{ $counts->get('pending_seller_approval', 0) }} Menunggu
        </span>
    </div>

    <div class="cod-filters">

        <a href="{{ route('seller.direct-orders.index') }}"
           class="cod-filter {{ !$status ? 'active' : '' }}">
            Semua ({{ $totalOrders }})
        </a>

        @foreach($labels as $key => $label)
            <a href="{{ route('seller.direct-orders.index', ['status' => $key]) }}"
               class="cod-filter {{ $status === $key ? 'active' : '' }}">
                {{ $label }} ({{ $counts->get($key, 0) }})
            </a>
        @endforeach

    </div>

    @forelse($orders as $order)

        @php
            $product = $order->listing;
            $imagePath = $product?->primaryImage?->image_path;

            $codStatus = $order->cod_status;
            $statusClass = $codStatus === 'approved'
                ? 'approved'
                : ($codStatus === 'rejected' ? 'rejected' : '');

            $statusLabel = $labels[$codStatus]
                ?? ucfirst(str_replace('_', ' ', $codStatus ?? 'Tidak diketahui'));
        @endphp

        <article class="cod-row">

            @if($imagePath)
                <img
                    class="cod-photo"
                    src="{{ asset('storage/' . $imagePath) }}"
                    alt="{{ $product?->title ?? 'Produk' }}"
                >
            @else
                <div class="cod-photo"
                     style="display:grid;place-items:center;color:var(--muted)">
                    <span class="material-symbols-outlined">inventory_2</span>
                </div>
            @endif

            <div>

                <span class="cod-tag {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

                <h3>{{ $product?->title ?? 'Produk tidak tersedia' }}</h3>

                <p>
                    Pembeli:
                    <strong>{{ $order->buyer?->name ?? 'Pengguna' }}</strong>
                </p>

                <p>
                    Kode pesanan: {{ $order->order_code }}
                </p>

                <p>
                    Lokasi: {{ $order->meeting_location ?? '-' }}
                </p>

                <p>
                    Jadwal:
                    {{ $order->meeting_datetime
                        ? $order->meeting_datetime->format('d M Y, H:i')
                        : '-' }}
                </p>

                <p class="cod-price">
                    Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
                </p>

                <p class="cod-date">
                    Diajukan {{ $order->created_at->format('d M Y, H:i') }}
                </p>

                @if($order->cod_status === 'pending_seller_approval')
                  <div class="cod-actions">

                      {{-- TOMBOL SETUJUI --}}
                      <form
                          action="{{ route('seller.direct-orders.approve', $order->id) }}"
                          method="POST"
                          class="cod-action-form"
                          onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan COD ini?')"
                      >
                          @csrf

                          <button type="submit" class="cod-btn cod-btn-approve">
                              ✓ Setujui Pengajuan
                          </button>
                      </form>

                      {{-- FORM TOLAK --}}
                      <form
                          action="{{ route('seller.direct-orders.reject', $order->id) }}"
                          method="POST"
                          class="cod-reject-form"
                          onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan COD ini?')"
                      >
                          @csrf

                          <textarea
                              name="reason"
                              maxlength="1000"
                              required
                              placeholder="Tuliskan alasan penolakan pengajuan COD..."
                          >{{ old('reason') }}</textarea>

                          <button type="submit" class="cod-btn cod-btn-reject">
                              Tolak Pengajuan
                          </button>
                      </form>

                  </div>

                    @elseif($order->cod_status === 'approved')

                        <div class="cod-decision-info">

                            <strong>Riwayat Transaksi COD</strong>

                            <p>
                                Pengajuan disetujui:
                                {{ $order->cod_approved_at?->format('d M Y, H:i') ?? '-' }}
                            </p>

                            @if ($order->cod_buyer_confirmed_at)

                                <p>
                                    Pembeli mengonfirmasi:
                                    {{ $order->cod_buyer_confirmed_at->format('d M Y, H:i') }}
                                </p>

                            @else

                                <p>
                                    Menunggu pembeli mengonfirmasi penerimaan barang.
                                </p>

                            @endif

                            @if ($order->cod_seller_confirmed_at)

                                <p>
                                    Penjual mengonfirmasi uang diterima:
                                    {{ $order->cod_seller_confirmed_at->format('d M Y, H:i') }}
                                </p>

                                <p style="color:var(--green);font-weight:800;">
                                    ✓ Transaksi telah selesai.
                                </p>

                            @elseif ($order->cod_buyer_confirmed_at)

                                <p>
                                    <strong>Pembeli sudah mengonfirmasi.</strong>
                                    Pastikan uang tunai benar-benar sudah diterima sebelum menyelesaikan transaksi.
                                </p>

                                <form
                                    action="{{ route('seller.direct-orders.confirm-payment-received', $order->id) }}"
                                    method="POST"
                                    class="cod-action-form"
                                    onsubmit="return confirm('Pastikan uang tunai sudah diterima. Selesaikan transaksi?')"
                                >
                                    @csrf

                                    <button type="submit" class="cod-btn cod-btn-approve">
                                        ✓ Konfirmasi Uang Diterima
                                    </button>
                                </form>

                            @else

                                <p>
                                    Menunggu konfirmasi penerimaan barang dan pembayaran dari pembeli.
                                </p>

                            @endif

                        </div>


              @elseif($order->cod_status === 'rejected')

                  <div class="cod-decision-info">
                      <strong style="color:var(--red);">
                          Pengajuan telah ditolak
                      </strong>

                      <p>
                          Alasan: {{ $order->cod_rejection_reason ?? '-' }}
                      </p>
                  </div>

              @endif

            </div>

        </article>

    @empty

        <div class="cod-empty">
            <span class="material-symbols-outlined">handshake</span>
            <strong>Belum ada pengajuan COD</strong>
            <p>
                Pengajuan COD dari pembeli akan muncul di halaman ini.
            </p>
        </div>

    @endforelse

    <div class="cod-pagination">
        <div>
            @if($orders->previousPageUrl())
                <a href="{{ $orders->previousPageUrl() }}">← Sebelumnya</a>
            @endif
        </div>

        <span>
            Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}
        </span>

        <div>
            @if($orders->nextPageUrl())
                <a href="{{ $orders->nextPageUrl() }}">Berikutnya →</a>
            @endif
        </div>
    </div>

</section>

@endsection
