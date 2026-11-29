<?php

namespace App\Console\Commands;

use App\Models\Auction;
use App\Services\AuctionClosingService;
use Illuminate\Console\Command;
use Throwable;

class CloseAuctions extends Command
{
    protected $signature = 'auctions:close';
    protected $description = 'Menutup lelang kedaluwarsa dan menentukan pemenang';

    public function handle(AuctionClosingService $service): int
    {
        $counts = ['winner' => 0, 'no_bids' => 0, 'skipped' => 0, 'failed' => 0];
        Auction::query()->whereIn('status', ['running', 'scheduled'])
            ->where('end_time', '<=', now())
            ->select(['id', 'listing_id'])->chunkById(100, function ($auctions) use ($service, &$counts) {
                foreach ($auctions as $auction) {
                    try {
                        $result = $service->close((int) $auction->id, (int) $auction->listing_id);
                        $counts[$result]++;
                        $this->line("Lelang #{$auction->id}: {$result}");
                    } catch (Throwable $e) {
                        report($e);
                        $counts['failed']++;
                        $this->error("Lelang #{$auction->id}: {$e->getMessage()}");
                    }
                }
            });
        $this->info(sprintf('Pemenang: %d | Tanpa bid: %d | Dilewati: %d | Gagal: %d', ...array_values($counts)));
        return $counts['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
