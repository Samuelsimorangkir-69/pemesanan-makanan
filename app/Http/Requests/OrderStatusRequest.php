<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                'Menunggu Konfirmasi',
                'Diproses',
                'Sedang Diantar',
                'Selesai',
                'Dibatalkan',
            ])],
        ];
    }
}
