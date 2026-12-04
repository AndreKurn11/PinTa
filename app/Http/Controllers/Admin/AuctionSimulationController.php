<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Listing;
use App\Services\AuctionClosingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class AuctionSimulationController extends Controller
{
  /**
   * Mempercepat akhir lelang untuk kebutuhan simulasi lokal/testing saja.
   */
  public function forceClose(
    Auction $auction,
    AuctionClosingService $service
  ): RedirectResponse {
    abort_unless(app()->environment(['local', 'testing']), 404);

    try {
      $result = DB::transaction(function () use ($auction, $service) {

        // Lock listing terlebih dahulu.
        Listing::withTrashed()
          ->lockForUpdate()
          ->findOrFail($auction->listing_id);

        // Lock auction.
        $lockedAuction = Auction::query()
          ->lockForUpdate()
          ->findOrFail($auction->id);

        if (!in_array(
          $lockedAuction->status,
          ['running', 'scheduled'],
          true
        )) {
          throw new RuntimeException(
            'Lelang ini sudah tidak aktif sehingga tidak dapat disimulasikan.'
          );
        }

        // Paksa waktu berakhir ke masa lalu.
        $lockedAuction->end_time = now()->subSecond();
        $lockedAuction->save();

        // Jalankan proses penutupan lelang normal.
        return $service->close(
          (int) $lockedAuction->id,
          (int) $lockedAuction->listing_id
        );
      }, 3);

      $message = match ($result) {
        'winner' =>
        'Simulasi berhasil: lelang ditutup dan pemenang berhasil ditentukan. Order pemenang sudah dibuat.',

        'no_bids' =>
        'Simulasi berhasil: lelang ditutup tanpa pemenang karena tidak ada penawaran.',

        default =>
        'Lelang tidak diproses. Periksa status dan waktu lelang.',
      };

      return back()->with(
        $result === 'skipped'
          ? 'error'
          : 'auction_simulation_success',
        $message
      );
    } catch (Throwable $e) {

      report($e);

      return back()->with(
        'error',
        'Simulasi gagal: ' . $e->getMessage()
      );
    }
  }
}
