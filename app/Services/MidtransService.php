<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use RuntimeException;

class MidtransService
{
  /**
   * Membuat transaksi pembayaran Snap Midtrans.
   */
  public function createSnapTransaction(Order $order): array
  {
    // Pastikan pesanan merupakan pembelian Direct.
    if (
      $order->order_type !== 'direct'
      || $order->payment_method !== 'transfer'
    ) {
      throw new RuntimeException(
        'Pesanan bukan transaksi pembayaran online Direct.'
      );
    }

    // Pastikan pesanan masih menunggu pembayaran.
    if ($order->status !== 'awaiting_payment') {
      throw new RuntimeException(
        'Pesanan tidak berada dalam status menunggu pembayaran.'
      );
    }

    // Ambil data pembeli dan produk.
    $order->loadMissing([
      'buyer',
      'listing',
    ]);

    $buyer = $order->buyer;
    $listing = $order->listing;

    if (!$buyer || !$listing) {
      throw new RuntimeException(
        'Data pembeli atau produk tidak ditemukan.'
      );
    }

    // Ambil konfigurasi Midtrans.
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

    // Nominal dalam Rupiah harus berupa integer.
    $grossAmount = (int) round(
      (float) $order->total_amount
    );

    $itemAmount = (int) round(
      (float) $order->item_amount
    );

    $feeAmount = $grossAmount - $itemAmount;

    if ($grossAmount <= 0 || $itemAmount <= 0 || $feeAmount < 0) {
      throw new RuntimeException(
        'Nominal pembayaran tidak valid.'
      );
    }

    // ID transaksi harus unik untuk setiap percobaan pembayaran.
    $transactionId = $order->order_code
      . '-'
      . Str::upper(Str::random(8));

    // Detail produk.
    $itemDetails = [
      [
        'id' => (string) $listing->id,
        'price' => $itemAmount,
        'quantity' => 1,
        'name' => mb_substr(
          $listing->title,
          0,
          50
        ),
      ],
    ];

    // Tambahkan biaya layanan jika ada.
    if ($feeAmount > 0) {
      $itemDetails[] = [
        'id' => 'PINTA-FEE',
        'price' => $feeAmount,
        'quantity' => 1,
        'name' => 'Biaya Layanan PinTa',
      ];
    }

    // Data transaksi yang dikirim ke Midtrans.
    $params = [
      'transaction_details' => [
        'order_id' => $transactionId,
        'gross_amount' => $grossAmount,
      ],

      'item_details' => $itemDetails,

      'customer_details' => [
        'first_name' => $buyer->name,
        'email' => $buyer->email,
        'phone' => $order->recipient_phone,
      ],

      'credit_card' => [
        'secure' => true,
      ],
    ];

    // Kirim transaksi ke Midtrans.
    $response = Snap::createTransaction($params);

    return [
      'transaction_id' => $transactionId,
      'snap_token' => $response->token,
      'redirect_url' => $response->redirect_url,
    ];
  }
}