<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDirectCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && $this->user()->hasRole('pembeli')
            && $this->user()->status === 'active';
    }

    public function rules(): array
    {
        return [
            // Metode pembayaran
            'payment_method' => [
                'required',
                'in:transfer,cod',
            ],

            // Informasi pembeli/penerima
            'recipient_name' => [
                'required',
                'string',
                'max:100',
            ],

            'recipient_phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],

            // Alamat pengiriman hanya untuk pembayaran online
            'delivery_address' => [
                'required_if:payment_method,transfer',
                'nullable',
                'string',
                'max:1000',
            ],

            // Lokasi pertemuan hanya untuk COD
            'meeting_location' => [
                'required_if:payment_method,cod',
                'nullable',
                'string',
                'max:1000',
            ],

            // Jadwal pertemuan hanya untuk COD
            'meeting_datetime' => [
                'required_if:payment_method,cod',
                'nullable',
                'date',
                'after:now',
            ],

            // Catatan tambahan
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' =>
            'Silakan pilih metode pembayaran.',

            'payment_method.in' =>
            'Metode pembayaran tidak valid.',

            'recipient_name.required' =>
            'Nama penerima wajib diisi.',

            'recipient_phone.required' =>
            'Nomor telepon wajib diisi.',

            'recipient_phone.regex' =>
            'Format nomor telepon tidak valid.',

            'delivery_address.required_if' =>
            'Alamat pengiriman wajib diisi untuk pembayaran online.',

            'meeting_location.required_if' =>
            'Lokasi pertemuan wajib diisi untuk pembayaran COD.',

            'meeting_datetime.required_if' =>
            'Jadwal pertemuan wajib ditentukan untuk pembayaran COD.',

            'meeting_datetime.date' =>
            'Format jadwal pertemuan tidak valid.',

            'meeting_datetime.after' =>
            'Jadwal pertemuan harus lebih dari waktu sekarang.',
        ];
    }
}
