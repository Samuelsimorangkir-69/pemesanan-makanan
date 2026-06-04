<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPelanggan();
    }

    public function rules(): array
    {
        return [
            'alamat_pengiriman' => ['required', 'string', 'min:10'],
            'metode_pembayaran' => ['required', 'in:Transfer Bank,COD,E-Wallet'],
        ];
    }

    public function messages(): array
    {
        return [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
        ];
    }
}
