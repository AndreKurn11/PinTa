<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBarterOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('pembeli')
            && $this->user()->status === 'active';
    }

    public function rules(): array
    {
        return [
            // Barang yang ditawarkan harus berupa barang.
            'source' => ['required', Rule::in(['listing', 'manual'])],

            'offered_listing_id' => [
                'exclude_unless:source,listing',
                'required',
                'integer',
                'exists:listings,id',
            ],

            'item_name' => [
                'exclude_unless:source,manual',
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'exclude_unless:source,manual',
                'nullable',
                'string',
                'max:2000',
            ],

            'item_condition' => [
                'exclude_unless:source,manual',
                'required',
                Rule::in(['like_new', 'good', 'fair', 'needs_repair']),
            ],

            'estimated_value' => [
                'exclude_unless:source,manual',
                'nullable',
                'integer',
                'min:0',
                'max:9999999999',
            ],

            'photo' => [
                'exclude_unless:source,manual',
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            // Hanya ada dua jenis kesepakatan.
            'offer_type' => [
                'required',
                Rule::in(['item', 'mixed']),
            ],

            'cash_amount' => [
                'required',
                'integer',
                'min:0',
                'max:9999999999',
                Rule::when(
                    $this->input('offer_type') === 'mixed',
                    ['min:1']
                ),
                Rule::when(
                    $this->input('offer_type') === 'item',
                    ['in:0']
                ),
            ],

            // Jadwal pertemuan.
            'meeting_location' => [
                'required',
                'string',
                'max:255',
            ],

            'meeting_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'meeting_time' => [
                'required',
                'date_format:H:i',
            ],

            'message' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'agreement' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'source' => 'sumber barang',
            'offered_listing_id' => 'barang yang ditawarkan',
            'item_name' => 'nama barang',
            'item_condition' => 'kondisi barang',
            'cash_amount' => 'tambahan uang',
            'meeting_location' => 'lokasi pertemuan',
            'meeting_date' => 'tanggal pertemuan',
            'meeting_time' => 'waktu pertemuan',
        ];
    }

    public function messages(): array
    {
        return [
            'offer_type.in' => 'Pilih barter barang saja atau barter dengan tambahan uang.',
            'cash_amount.min' => 'Tambahan uang harus lebih dari Rp0 untuk kesepakatan barter campuran.',
            'cash_amount.in' => 'Barter barang saja tidak boleh memiliki tambahan uang.',
            'meeting_date.after_or_equal' => 'Tanggal pertemuan tidak boleh sebelum hari ini.',
        ];
    }
}
