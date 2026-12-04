
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Kolom tambahan untuk transaksi COD
        |--------------------------------------------------------------------------
        */
        Schema::table('orders', function (Blueprint $table) {
            // Data pertemuan yang diajukan pembeli
            $table->text('meeting_location')->nullable();
            $table->dateTime('meeting_datetime')->nullable();

            // Status khusus alur COD
            $table->string('cod_status', 40)->nullable()->index();

            // Catatan jika pengajuan COD ditolak
            $table->text('cod_rejection_reason')->nullable();

            // Waktu persetujuan penjual
            $table->dateTime('cod_approved_at')->nullable();

            // Konfirmasi kedua pihak setelah transaksi tatap muka
            $table->dateTime('cod_buyer_confirmed_at')->nullable();
            $table->dateTime('cod_seller_confirmed_at')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | Tabel pencatatan pembayaran Midtrans
        |--------------------------------------------------------------------------
        */
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('provider', 30)->default('midtrans');

            // ID transaksi dari Midtrans
            $table->string('transaction_id')->nullable()->unique();

            // Token dan URL pembayaran Snap Midtrans
            $table->text('snap_token')->nullable();
            $table->text('redirect_url')->nullable();

            // Informasi metode pembayaran dari Midtrans
            $table->string('payment_type', 50)->nullable();
            $table->string('payment_channel', 50)->nullable();
            $table->string('payment_code', 100)->nullable();

            // Nilai dan status transaksi
            $table->decimal('amount', 12, 2);
            $table->string('status', 30)->default('pending')->index();

            // Respons asli dari Midtrans untuk kebutuhan audit
            $table->json('response_payload')->nullable();

            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['cod_status']);

            $table->dropColumn([
                'meeting_location',
                'meeting_datetime',
                'cod_status',
                'cod_rejection_reason',
                'cod_approved_at',
                'cod_buyer_confirmed_at',
                'cod_seller_confirmed_at',
            ]);
        });
    }
};
