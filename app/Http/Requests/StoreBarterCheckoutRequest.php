<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBarterCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('pembeli')
            && $this->user()->status === 'active';
    }

    public function rules(): array
    {
        return [
            // Barter pada alur baru hanya menggunakan COD.
            'delivery_method' => ['required', 'in:cod'],

            // Alamat/area awal pembeli.
            // Titik temu final dipilih pada tahap pengajuan barter.
            'delivery_address' => ['required', 'string', 'max:1000'],

            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'delivery_method' => 'metode serah terima',
            'delivery_address' => 'alamat atau area domisili',
            'notes' => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_method.in' => 'Barter hanya dapat dilakukan dengan COD atau bertemu langsung.',
        ];
    }
}
