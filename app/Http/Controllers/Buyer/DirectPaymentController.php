<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class DirectPaymentController extends Controller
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

    $directOrder = Order::whereKey($order)
      ->where('buyer_id', $request->user()->id)
      ->where('order_type', 'direct')
      ->firstOrFail();

    if (
      $directOrder->status !== 'awaiting_payment'
      || $directOrder->payment_method !== 'transfer'
    ) {
      return response()->json([
        'message' => 'Pesanan ini tidak sedang menunggu pembayaran online.',
      ], 422);
    }

    // Gunakan kembali token pembayaran yang masih berstatus pending.
    $existingPayment = $directOrder->payments()
      ->where('provider', 'midtrans')
      ->where('status', 'pending')
      ->whereNotNull('snap_token')
      ->latest('id')
      ->first();

    if ($existingPayment) {
      return response()->json([
        'snap_token' => $existingPayment->snap_token,
      ]);
    }

    try {
      $snapData = $midtransService->createSnapTransaction($directOrder);

      Payment::create([
        'order_id' => $directOrder->id,
        'provider' => 'midtrans',
        'transaction_id' => $snapData['transaction_id'],
        'snap_token' => $snapData['snap_token'],
        'redirect_url' => $snapData['redirect_url'],
        'amount' => $directOrder->total_amount,
        'status' => 'pending',
      ]);

      return response()->json([
        'snap_token' => $snapData['snap_token'],
      ]);
    } catch (Throwable $e) {
      Log::error('Gagal menyiapkan pembayaran Direct.', [
        'order_id' => $directOrder->id,
        'error' => $e->getMessage(),
      ]);

      return response()->json([
        'message' => 'Gagal menyiapkan pembayaran. Silakan coba kembali.',
      ], 500);
    }
  }
}
