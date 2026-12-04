<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
  public function handle(Request $request)
  {
    $notification = $request->all();

    // Ambil data penting dari notifikasi Midtrans.
    $orderId = $notification['order_id'] ?? null;
    $statusCode = $notification['status_code'] ?? null;
    $grossAmount = $notification['gross_amount'] ?? null;
    $signatureKey = $notification['signature_key'] ?? null;

    if (
      !$orderId ||
      !$statusCode ||
      !$grossAmount ||
      !$signatureKey
    ) {
      return response()->json([
        'message' => 'Data notifikasi tidak lengkap.'
      ], 400);
    }

    // Verifikasi signature menggunakan Signature Secret Key.
    $signatureSecretKey = config('services.midtrans.signature_key');

    if (!$signatureSecretKey) {
      Log::error('Midtrans Signature Secret Key belum dikonfigurasi.');

      return response()->json([
        'message' => 'Signature Secret Key belum dikonfigurasi.'
      ], 500);
    }

    $expectedSignature = hash(
      'sha512',
      $orderId . $statusCode . $grossAmount . $signatureSecretKey
    );

    if (!hash_equals($expectedSignature, $signatureKey)) {
      Log::warning('Signature Midtrans tidak valid.', [
        'order_id' => $orderId,
      ]);

      return response()->json([
        'message' => 'Signature tidak valid.'
      ], 403);
    }

    try {
      DB::transaction(function () use ($notification, $orderId, $grossAmount) {

        // Cari pembayaran berdasarkan order_id yang dikirim ke Midtrans.
        $payment = Payment::where('transaction_id', $orderId)
          ->lockForUpdate()
          ->firstOrFail();

        $order = Order::whereKey($payment->order_id)
          ->lockForUpdate()
          ->firstOrFail();

        // Pastikan pembayaran memang milik pesanan Direct online.
        if (
          !in_array($order->order_type, ['direct', 'auction'], true)
          || $order->payment_method !== 'transfer'
        ) {
          throw new \RuntimeException(
            'Notifikasi bukan untuk pembayaran online yang valid.'
          );
        }

        // Pastikan nominal sesuai dengan pesanan.
        $notificationAmount = number_format(
          (float) $grossAmount,
          2,
          '.',
          ''
        );

        $paymentAmount = number_format(
          (float) $payment->amount,
          2,
          '.',
          ''
        );

        if ($notificationAmount !== $paymentAmount) {
          throw new \RuntimeException(
            'Nominal notifikasi tidak sesuai dengan pembayaran.'
          );
        }

        $transactionStatus = strtolower(
          $notification['transaction_status'] ?? ''
        );

        $fraudStatus = strtolower(
          $notification['fraud_status'] ?? ''
        );

        // Simpan data notifikasi untuk audit.
        $payment->response_payload = $notification;

        $payment->payment_type =
          $notification['payment_type'] ?? $payment->payment_type;

        // Pembayaran berhasil.
        if (
          in_array($transactionStatus, ['settlement', 'capture'], true)
          && (string) ($notification['status_code'] ?? '') === '200'
          && (
            !isset($notification['fraud_status'])
            || $fraudStatus === 'accept'
          )
        ) {
          // Jangan menurunkan status pembayaran yang sudah berhasil.
          $payment->status = 'paid';
          $payment->paid_at = $payment->paid_at ?? now();

          if ($order->status === 'awaiting_payment') {
            $order->status = 'paid';
            $order->save();
          }
        }

        // Pembayaran masih menunggu.
        elseif ($transactionStatus === 'pending') {
          if ($payment->status !== 'paid') {
            $payment->status = 'pending';
          }
        }

        // Pembayaran gagal atau kedaluwarsa.
        elseif (in_array(
          $transactionStatus,
          ['deny', 'cancel', 'expire', 'failure'],
          true
        )) {
          if ($payment->status !== 'paid') {
            $payment->status = match ($transactionStatus) {
              'expire' => 'expired',
              'cancel' => 'cancelled',
              default => 'failed',
            };

            if ($order->status === 'awaiting_payment') {
              $order->status = 'cancelled';
              $order->save();
            }
          }
        }

        $payment->response_payload = $notification;
        $payment->save();
      }, 3);

      return response()->json([
        'message' => 'Notifikasi berhasil diproses.'
      ], 200);
    } catch (\Throwable $e) {

      Log::error('Gagal memproses notifikasi Midtrans.', [
        'order_id' => $orderId,
        'error' => $e->getMessage(),
      ]);

      return response()->json([
        'message' => 'Gagal memproses notifikasi.'
      ], 500);
    }
  }
}
