<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->status === 'active'
            && $this->user()->hasRole('pembeli');
    }

    public function rules(): array
    {
        return [
            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:9999999999',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Masukkan nominal penawaran.',
            'amount.integer' => 'Nominal harus berupa rupiah bulat.',
            'amount.min' => 'Nominal harus lebih dari Rp0.',
            'amount.max' => 'Nominal melebihi batas yang diizinkan.',
        ];
    }
}
