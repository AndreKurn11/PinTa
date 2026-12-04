<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use RuntimeException;

class MidtransService
{
  public function createSnapTransaction(Order $order): array
  {
    // Mendukung Direct dan Auction.
    if (
      !in_array($order->order_type, ['direct', 'auction'], true)
      || $order->payment_method !== 'transfer'
    ) {
      throw new RuntimeException(
        'Pesanan bukan transaksi pembayaran online yang valid.'
      );
    }

    if ($order->status !== 'awaiting_payment') {
      throw new RuntimeException(
        'Pesanan tidak berada dalam status menunggu pembayaran.'
      );
    }

    $order->loadMissing(['buyer', 'listing']);

    $buyer = $order->buyer;
    $listing = $order->listing;

    if (!$buyer || !$listing) {
      throw new RuntimeException(
        'Data pembeli atau produk tidak ditemukan.'
      );
    }

    $serverKey = config('services.midtrans.server_key');
    $clientKey = config('services.midtrans.client_key');

    if (!$serverKey || !$clientKey) {
      throw new RuntimeException(
        'Konfigurasi API Key Midtrans belum lengkap.'
      );
    }

    Config::$serverKey = $serverKey;
    Config::$clientKey = $clientKey;

    Config::$isProduction = (bool) config(
      'services.midtrans.is_production',
      false
    );

    Config::$isSanitized = (bool) config(
      'services.midtrans.is_sanitized',
      true
    );

    Config::$is3ds = (bool) config(
      'services.midtrans.is_3ds',
      true
    );

    $grossAmount = (int) round(
      (float) $order->total_amount
    );

    $itemAmount = (int) round(
      (float) $order->item_amount
    );

    $feeAmount = $grossAmount - $itemAmount;

    if (
      $grossAmount <= 0
      || $itemAmount <= 0
      || $feeAmount < 0
    ) {
      throw new RuntimeException(
        'Nominal pembayaran tidak valid.'
      );
    }

    $transactionId = $order->order_code
      . '-'
      . Str::upper(Str::random(8));

    $itemDetails = [
      [
        'id' => (string) $listing->id,
        'price' => $itemAmount,
        'quantity' => 1,
        'name' => mb_substr($listing->title, 0, 50),
      ],
    ];

    if ($feeAmount > 0) {
      $itemDetails[] = [
        'id' => 'PINTA-FEE',
        'price' => $feeAmount,
        'quantity' => 1,
        'name' => 'Biaya Layanan PinTa',
      ];
    }

    $params = [
      'transaction_details' => [
        'order_id' => $transactionId,
        'gross_amount' => $grossAmount,
      ],

      'item_details' => $itemDetails,

      'customer_details' => [
        'first_name' => $buyer->name,
        'email' => $buyer->email,
        'phone' => $order->recipient_phone ?: $buyer->phone,
      ],

      'credit_card' => [
        'secure' => true,
      ],
    ];

    $response = Snap::createTransaction($params);

    return [
      'transaction_id' => $transactionId,
      'snap_token' => $response->token,
      'redirect_url' => $response->redirect_url,
    ];
  }
}
