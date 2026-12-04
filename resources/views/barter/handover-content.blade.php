@php
    $offer = $order->barterOffer;
    $transaction = $order->barterTransaction;
    $draft = $offer->checkoutDraft;

    $isBuyer = (int) auth()->id() === (int) $order->buyer_id;
    $side = $isBuyer ? 'buyer' : 'seller';

    $buyerConfirmed = !is_null($transaction->buyer_received_at);
    $sellerConfirmed = !is_null($transaction->seller_received_at);

    $myConfirmed = $isBuyer
        ? $buyerConfirmed
        : $sellerConfirmed;

    $isMixed = $offer->offer_type === 'mixed';
    $cashAmount = (float) $offer->cash_amount;

    $isCod = $draft && $draft->delivery_method === 'cod';

    $canAct = $paymentReady
        && $transaction->inspection_status !== 'failed'
        && $offer->status === 'accepted'
        && $isCod
        && $order->status !== 'completed';

    $back = $isBuyer
        ? route('barter.offers.show', $offer->id)
        : route('seller.barter.show', $offer->id);
@endphp

<div class="handover-title">
    <a href="{{ $back }}">← Kembali ke Detail Penawaran</a>

    <h1>Serah Terima Barter</h1>

    <p>{{ $order->order_code }} · Pertemuan langsung / COD</p>
</div>

@if(session('success'))
    <div class="handover-info" role="status">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="handover-error" role="alert">
        {{ $errors->first() }}
    </div>
@endif

<div class="handover-grid">

    <div>

        {{-- BARANG YANG DIPERTUKARKAN --}}
        <section class="handover-card">

            <div class="handover-heading">
                <h2>Barang yang Dipertukarkan</h2>

                <span class="handover-badge">
                    {{ $order->status === 'completed' ? 'Selesai' : 'Proses Barter' }}
                </span>
            </div>

            <div class="handover-row">
                <div>
                    <small>Barang penjual</small>
                    <h3>{{ $order->listing->title }}</h3>
                    <p>{{ $order->seller->name }}</p>
                </div>

                <span class="material-symbols-outlined">
                    inventory_2
                </span>
            </div>

            @forelse($offer->items as $item)

                <div class="handover-row">
                    <div>
                        <small>Barang pembeli</small>
                        <h3>{{ $item->item_name }}</h3>
                        <p>{{ $order->buyer->name }}</p>
                    </div>

                    <span class="material-symbols-outlined">
                        swap_horiz
                    </span>
                </div>

            @empty

                <div class="handover-info">
                    Data barang yang ditawarkan pembeli tidak tersedia.
                </div>

            @endforelse

        </section>


        {{-- PROGRES KONFIRMASI --}}
        <section class="handover-card">

            <h2>Progres Konfirmasi</h2>

            <div class="handover-row">
                <div>
                    <h3>Konfirmasi pembeli</h3>

                    <p>
                        {{ $transaction->buyer_received_at
                            ? $transaction->buyer_received_at->format('d/m/Y H:i')
                            : 'Belum melakukan konfirmasi' }}
                    </p>
                </div>

                <span class="handover-badge">
                    {{ $buyerConfirmed ? 'Dikonfirmasi' : 'Menunggu' }}
                </span>
            </div>

            <div class="handover-row">
                <div>
                    <h3>Konfirmasi penjual</h3>

                    <p>
                        {{ $transaction->seller_received_at
                            ? $transaction->seller_received_at->format('d/m/Y H:i')
                            : 'Belum melakukan konfirmasi' }}
                    </p>
                </div>

                <span class="handover-badge">
                    {{ $sellerConfirmed ? 'Dikonfirmasi' : 'Menunggu' }}
                </span>
            </div>

            @if($buyerConfirmed && $sellerConfirmed)
                <div class="handover-info">
                    Kedua pihak sudah mengonfirmasi pertukaran barang.
                    Transaksi telah selesai.
                </div>
            @else
                <div class="handover-info">
                    Transaksi baru selesai setelah pembeli dan penjual
                    sama-sama mengonfirmasi serah terima.
                </div>
            @endif

        </section>


        {{-- INFORMASI PERTEMUAN --}}
        <section class="handover-card">

            <h2>Informasi Pertemuan</h2>

            <div class="handover-row">
                <div>
                    <small>Lokasi pertemuan</small>
                    <h3>{{ $offer->meeting_location ?: 'Belum ditentukan' }}</h3>
                </div>
            </div>

            <div class="handover-row">
                <div>
                    <small>Tanggal pertemuan</small>
                    <h3>
                        {{ $offer->meeting_date
                            ? \Carbon\Carbon::parse($offer->meeting_date)->translatedFormat('d F Y')
                            : 'Belum ditentukan' }}
                    </h3>
                </div>
            </div>

            <div class="handover-row">
                <div>
                    <small>Waktu pertemuan</small>
                    <h3>
                        {{ $offer->meeting_time
                            ? substr((string) $offer->meeting_time, 0, 5) . ' WIB'
                            : 'Belum ditentukan' }}
                    </h3>
                </div>
            </div>

            <p>
                Pastikan kedua pihak bertemu sesuai kesepakatan
                dan memeriksa kondisi barang sebelum melakukan konfirmasi.
            </p>

            @if($draft && $draft->notes)
                <div class="handover-info">
                    <strong>Catatan checkout:</strong>
                    <p>{{ $draft->notes }}</p>
                </div>
            @endif

        </section>

    </div>


    {{-- RINGKASAN DAN AKSI --}}
    <aside class="handover-card">

        <h2>Ringkasan Kesepakatan</h2>

        <div class="handover-row">
            <span>Tipe barter</span>

            <strong>
                {{ $isMixed ? 'Barang + Uang' : 'Barang dengan Barang' }}
            </strong>
        </div>

        <div class="handover-row">
            <span>Tambahan uang</span>

            <strong>
                Rp {{ number_format($cashAmount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="handover-row">
            <span>Biaya platform</span>

            <strong>
                Rp {{ number_format($order->platform_fee_amount, 0, ',', '.') }}
            </strong>
        </div>


        {{-- STATUS SELESAI --}}
        @if($order->status === 'completed')

            <div class="handover-info">
                <strong>Barter berhasil diselesaikan!</strong>

                <p>
                    Buyer dan seller sudah mengonfirmasi pertukaran.
                    Kedua barang telah selesai dipertukarkan.
                </p>

                @if($order->completed_at)
                    <p>
                        Waktu selesai:
                        {{ $order->completed_at->format('d/m/Y H:i') }}
                    </p>
                @endif
            </div>


        {{-- PEMERIKSAAN GAGAL --}}
        @elseif($transaction->inspection_status === 'failed')

            <div class="handover-error">
                Barang tidak lolos pemeriksaan.
                Silakan hubungi admin.
            </div>


        {{-- ORDER BELUM SIAP --}}
        @elseif(!$canAct)

            <div class="handover-info">
                Serah terima belum dapat dilakukan.
                Pastikan penawaran sudah diterima dan order memenuhi
                persyaratan serah terima.
            </div>


        {{-- SUDAH KONFIRMASI --}}
        @elseif($myConfirmed)

            <div class="handover-info">
                <strong>Konfirmasi berhasil dicatat.</strong>

                <p>
                    @if($isBuyer)
                        Konfirmasi pembeli sudah tersimpan.
                        Sekarang menunggu penjual mengonfirmasi pertukaran.
                    @else
                        Konfirmasi penjual sudah tersimpan.
                        Sekarang menunggu pembeli mengonfirmasi pertukaran.
                    @endif
                </p>
            </div>


        {{-- FORM KONFIRMASI --}}
        @else

            <div class="handover-info">
                @if($isMixed)
                    Pastikan barang sudah dipertukarkan dan uang tambahan
                    sebesar Rp {{ number_format($cashAmount, 0, ',', '.') }}
                    sudah diserahkan secara langsung.
                @else
                    Pastikan kedua barang sudah dipertukarkan
                    dan kondisinya sesuai kesepakatan.
                @endif
            </div>

            <form
                method="POST"
                action="{{ route('barter.handover.receive', $order->id) }}"
                onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi pertukaran barang ini?')"
            >
                @csrf

                <label class="handover-agree">
                    <input
                        type="checkbox"
                        name="agreement"
                        value="1"
                        required
                    >

                    @if($isBuyer)
                        Saya menyatakan sudah menerima barang dari penjual
                        dan menyerahkan barang serta uang tambahan (jika ada).
                    @else
                        Saya menyatakan sudah menerima barang dari pembeli
                        dan menyerahkan barang serta menerima uang tambahan
                        (jika ada).
                    @endif
                </label>

                <button class="handover-btn" type="submit">
                    Konfirmasi Pertukaran Selesai
                </button>
            </form>

        @endif

    </aside>

</div>
