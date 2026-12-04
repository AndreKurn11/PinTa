<div class="auction-row">
    @if($auction->listing?->primaryImage?->image_path)
        <img class="photo" src="{{ \Illuminate\Support\Facades\Storage::url($auction->listing->primaryImage->image_path) }}" alt="Foto produk">
    @else
        <div class="photo">PinTa</div>
    @endif
    <div class="info">
        
        <span class="status {{
            $auction->result_label === 'Menang'
                ? 'win'
                : ($auction->result_label === 'Kalah'
                    ? 'loss'
                    : ($auction->result_label === 'Tersalip'
                        ? 'outbid'
                        : ''))
        }}">
            {{ $auction->result_label }}
        </span>
        <h2>{{ $auction->listing?->title ?? 'Produk tidak tersedia' }}</h2>
        <p class="muted">{{ $auction->listing?->seller?->name ?? 'Penjual' }} · {{ $auction->my_bid_count }} penawaran Anda</p>
        <p class="muted"> Jadwal berakhir: {{ $auction->end_time->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</p>
    </div>
</div>
<div class="prices">
    <div>Tawaran saya<strong>Rp{{ number_format($auction->my_best_bid ?? 0, 0, ',', '.') }}</strong></div>
    <div>{{ $auction->status === 'closed' ? 'Harga akhir' : 'Harga saat ini' }}<strong>Rp{{ number_format($auction->current_price, 0, ',', '.') }}</strong></div>
    <div>Harga pembuka<strong>Rp{{ number_format($auction->start_price, 0, ',', '.') }}</strong></div>
</div>

@if(in_array($auction->result_label, ['Tersalip', 'Tawaran tertinggi'], true))

    <p class="note {{ $auction->result_label === 'Tersalip'
        ? 'outbid-note'
        : '' }}">

        {{ $auction->result_label === 'Tersalip'
            ? 'Tawaran Anda tersalip. '
            : 'Tawaran Anda saat ini tertinggi. ' }}

        @if((int) $auction->current_price + (int) $auction->min_increment <= 9999999999)

            Minimal bid berikutnya
            Rp{{ number_format(
                (int) $auction->current_price
                + (int) $auction->min_increment,
                0, ',', '.'
            ) }}.

        @else

            Nominal berikutnya melampaui batas sistem.

        @endif

    </p>

@endif
