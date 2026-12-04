<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuctionPaymentController extends Controller
{
  public function pay(
    Request $request,
    int $order,
    MidtransService $midtransService
  ) {
    abort_unless(
      $request->user()->status === 'active'
        && $request->user()->hasRole('pembeli'),
      403,
      'Akun tidak memiliki akses pembayaran.'
    );

    $auctionOrder = Order::whereKey($order)
      ->where('buyer_id', $request->user()->id)
      ->where('order_type', 'auction')
      ->firstOrFail();

    if (
      $auctionOrder->status !== 'awaiting_payment'
      || $auctionOrder->payment_method !== 'transfer'
    ) {
      return response()->json([
        'message' => 'Pesanan tidak dapat dibayar.'
      ], 422);
    }

    // Gunakan pembayaran pending yang masih tersedia.
    $existingPayment = $auctionOrder->payments()
      ->where('provider', 'midtrans')
      ->where('status', 'pending')
      ->latest('id')
      ->first();

    if ($existingPayment && $existingPayment->snap_token) {
      return response()->json([
        'snap_token' => $existingPayment->snap_token,
      ]);
    }

    try {
      $snapData = $midtransService
        ->createSnapTransaction($auctionOrder);

      Payment::create([
        'order_id' => $auctionOrder->id,
        'provider' => 'midtrans',
        'transaction_id' => $snapData['transaction_id'],
        'snap_token' => $snapData['snap_token'],
        'redirect_url' => $snapData['redirect_url'],
        'amount' => $auctionOrder->total_amount,
        'status' => 'pending',
      ]);

      return response()->json([
        'snap_token' => $snapData['snap_token'],
      ]);
    } catch (\Throwable $e) {

      \Illuminate\Support\Facades\Log::error(
        'Gagal membuat pembayaran lelang.',
        [
          'order_id' => $auctionOrder->id,
          'error' => $e->getMessage(),
        ]
      );

      return response()->json([
        'message' => 'Gagal menyiapkan pembayaran. Silakan coba kembali.'
      ], 500);
    }
  }
}
