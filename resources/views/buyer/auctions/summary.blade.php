<div class="auction-row">
    @if($auction->listing?->primaryImage?->image_path)
        <img class="photo" src="{{ \Illuminate\Support\Facades\Storage::url($auction->listing->primaryImage->image_path) }}" alt="Foto produk">
    @else
        <div class="photo">PinTa</div>
    @endif
    <div class="info">
        <span class="status {{ $auction->result_label === 'Menang' ? 'win' : ($auction->result_label === 'Kalah' ? 'loss' : '') }}">{{ $auction->result_label }}</span>
        <h2>{{ $auction->listing?->title ?? 'Produk tidak tersedia' }}</h2>
        <p class="muted">{{ $auction->listing?->seller?->name ?? 'Penjual' }} · {{ $auction->my_bid_count }} penawaran Anda</p>
        <p class="muted">Jadwal berakhir: {{ $auction->end_time->format('d/m/Y H:i:s') }}</p>
    </div>
</div>
<div class="prices">
    <div>Tawaran saya<strong>Rp{{ number_format($auction->my_best_bid ?? 0, 0, ',', '.') }}</strong></div>
    <div>{{ $auction->status === 'closed' ? 'Harga akhir' : 'Harga saat ini' }}<strong>Rp{{ number_format($auction->current_price, 0, ',', '.') }}</strong></div>
    <div>Harga pembuka<strong>Rp{{ number_format($auction->start_price, 0, ',', '.') }}</strong></div>
</div>
