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

            'delivery_address' => [
                'required',
                'string',
                'max:1000',
            ],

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
            'recipient_name.required' =>
            'Nama penerima wajib diisi.',

            'recipient_phone.required' =>
            'Nomor telepon wajib diisi.',

            'recipient_phone.regex' =>
            'Format nomor telepon tidak valid.',

            'delivery_address.required' =>
            'Alamat pengiriman wajib diisi.',
        ];
    }
}
