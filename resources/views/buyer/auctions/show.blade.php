@extends('buyer.auctions.layout')

@section('title', 'Detail Lelang Saya')

@section('content')

    <a class="muted" href="{{ route('auction.mine.index') }}">
        ← Kembali ke Lelang Saya
    </a>

    <h1>Detail Lelang Saya</h1>

    <section class="card">
        @include('buyer.auctions.summary')

        @if(
            in_array($auction->result_label, ['Tersalip', 'Tawaran tertinggi'], true)
            && $auction->listing?->status === 'active'
            && !$auction->listing->trashed()
        )
            <div class="actions">
                <a class="btn" href="{{ route('products.show', $auction->listing_id) }}">
                    Lihat Lelang / Ajukan Bid
                </a>
            </div>
        @endif
    </section>

    {{-- PEMENANG LELANG --}}
    @if($auction->result_label === 'Menang')

        <section class="card">

            <h2>Selamat, Anda memenangkan lelang!</h2>

            @if($order)

                <div class="bid-row">
                    <span>Kode Order</span>
                    <strong>{{ $order->order_code }}</strong>
                </div>

                <div class="bid-row">
                    <span>Harga Akhir Lelang</span>
                    <strong>
                        Rp{{ number_format($order->item_amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="bid-row">
                    <span>Fee Platform</span>
                    <strong>
                        Rp{{ number_format($order->platform_fee_amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="bid-row">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="bid-row">
                    <span>Status Pesanan</span>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </strong>
                </div>

                <div class="bid-row">
                    <span>Metode Pembayaran</span>
                    <strong>Midtrans - Pembayaran Online</strong>
                </div>

                {{-- STATUS PEMBAYARAN --}}
                @if($order->status === 'awaiting_payment')

                    @if($order->latestPayment)
                        <div class="bid-row">
                            <span>Status Pembayaran</span>
                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $order->latestPayment->status)) }}
                            </strong>
                        </div>
                    @endif

                    <div class="auction-payment-box">

                        <div class="payment-icon">💳</div>

                        <h3>Pembayaran Belum Diselesaikan</h3>

                        <p>
                            Selamat! Anda terpilih sebagai pemenang lelang.
                            Silakan selesaikan pembayaran agar penjual dapat
                            memproses pesanan Anda.
                        </p>

                        <form
                            action="{{ route('orders.auction.payment', ['order' => $order->id], false) }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="button"
                                class="auction-pay-button"
                                onclick="payAuction({{ $order->id }}, this)"
                            >
                                Bayar Sekarang →
                            </button>
                        </form>

                        <small>
                            Anda akan diarahkan ke halaman pembayaran Midtrans.
                        </small>

                    </div>

                @elseif($order->status === 'paid')

                    <div class="auction-payment-success">
                        <strong>✓ Pembayaran Berhasil!</strong>
                        <p>
                            Pembayaran Anda telah diterima.
                            Silakan pantau perkembangan pesanan melalui
                            halaman Pesanan Saya.
                        </p>

                        <a href="{{ route('orders.index') }}" class="btn">
                            Lihat Pesanan Saya
                        </a>
                    </div>

                @elseif($order->status === 'cancelled')

                    <div class="auction-payment-failed">
                        <strong>Pesanan Dibatalkan</strong>
                        <p>
                            Pesanan lelang ini sudah dibatalkan.
                        </p>
                    </div>

                @else

                    <div class="auction-payment-success">
                        <strong>Pesanan Sedang Diproses</strong>
                        <p>
                            Status pesanan:
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </p>

                        <a href="{{ route('orders.index') }}" class="btn">
                            Lihat Pesanan Saya
                        </a>
                    </div>

                @endif

            @else

                <p class="note">
                    Data order belum ditemukan. Hubungi pengelola sistem;
                    jangan membuat order ulang.
                </p>

            @endif

        </section>

    @elseif($auction->result_label === 'Kalah')

        <section class="card">
            <h2>Lelang telah berakhir</h2>

            <p>
                Penawaran Anda belum menjadi pemenang.
                Tidak ada kewajiban pembayaran dari lelang ini.
            </p>

            <a class="btn secondary" href="{{ route('dashboard') }}">
                Cari Barang Lain
            </a>
        </section>

    @elseif($auction->result_label === 'Menunggu penutupan')

        <p class="note">
            Waktu lelang habis. Tunggu sistem menyelesaikan
            penentuan pemenang.
        </p>

    @endif

    {{-- RIWAYAT PENAWARAN --}}
    <section class="card">

        <h2>Riwayat Penawaran Saya</h2>

        @forelse($bids as $bid)

            <div class="bid-row">

                <span>
                    {{ $bid->bid_time->format('d/m/Y H:i:s') }}

                    @if($auction->status === 'closed' && $bid->is_winning)
                        <span class="status win">Pemenang</span>
                    @endif
                </span>

                <strong>
                    Rp{{ number_format($bid->amount, 0, ',', '.') }}
                </strong>

            </div>

        @empty

            <p>Belum ada penawaran.</p>

        @endforelse

        @include('buyer.auctions.pagination', [
            'paginator' => $bids
        ])

    </section>

@endsection

@push('styles')
<style>
    .auction-payment-box {
        margin-top: 24px;
        padding: 24px;
        border: 1px solid #ead9cd;
        border-radius: 15px;
        background: #fffaf6;
        text-align: center;
    }

    .payment-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .auction-payment-box h3 {
        color: #75432f;
        font-size: 18px;
        margin-bottom: 10px;
    }

    .auction-payment-box p {
        color: #827b75;
        font-size: 13px;
        line-height: 1.7;
        max-width: 500px;
        margin: 0 auto 20px;
    }

    .auction-pay-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        min-width: 220px;
        padding: 14px 25px;
        border: none;
        border-radius: 10px;
        background: #9a5b3d;
        color: white;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .auction-pay-button:hover {
        background: #75432f;
        transform: translateY(-2px);
    }

    .auction-payment-box small {
        display: block;
        margin-top: 13px;
        color: #827b75;
        font-size: 11px;
    }

    .auction-payment-success {
        margin-top: 20px;
        padding: 18px;
        border-radius: 12px;
        background: #eaf7ef;
        color: #287a55;
        line-height: 1.7;
    }

    .auction-payment-success p {
        margin: 8px 0 15px;
        font-size: 13px;
    }

    .auction-payment-failed {
        margin-top: 20px;
        padding: 18px;
        border-radius: 12px;
        background: #fff0ee;
        color: #b42318;
    }

    .auction-payment-failed p {
        margin-top: 7px;
        font-size: 13px;
    }
</style>
@endpush

@push('scripts')
    {{-- Midtrans Snap Sandbox --}}
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>
        async function payAuction(orderId, button) {
            const form = button.closest('form');
            const tokenInput = form?.querySelector('input[name="_token"]');

            if (!window.snap) {
                alert('Midtrans Snap belum berhasil dimuat. Periksa koneksi atau Client Key.');
                console.error('window.snap tidak tersedia.');
                return;
            }

            if (!form || !tokenInput) {
                alert('Form pembayaran atau CSRF token tidak ditemukan.');
                return;
            }

            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = 'Menyiapkan pembayaran...';

            try {
                console.log('Payment URL:', form.action);
                console.log('Current origin:', window.location.origin);

                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': tokenInput.value
                    }
                });

                const responseText = await response.text();
                let data;

                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('Respons server bukan JSON:', responseText);
                    throw new Error('Server mengirim respons yang tidak valid. Periksa log Laravel.');
                }

                if (!response.ok) {
                    throw new Error(data.message || `Permintaan pembayaran gagal (HTTP ${response.status}).`);
                }

                if (!data.snap_token) {
                    throw new Error(data.message || 'Snap Token tidak ditemukan.');
                }

                button.disabled = false;
                button.innerHTML = originalText;

                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        alert('Pembayaran berhasil!');
                        window.location.reload();
                    },
                    onPending: function(result) {
                        alert('Pembayaran sedang menunggu konfirmasi.');
                        window.location.reload();
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba kembali.');
                        console.error('Midtrans error:', result);
                    },
                    onClose: function() {
                        console.log('Popup Midtrans ditutup oleh pengguna.');
                    }
                });
            } catch (error) {
                console.error('Auction Payment Error:', error);
                alert(error.message || 'Terjadi kesalahan saat menyiapkan pembayaran.');
                button.disabled = false;
                button.innerHTML = originalText;
            }
        }
    </script>
@endpush
