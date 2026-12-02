<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_type' => ['required', 'string', Rule::in(['makanan', 'minuman', 'pasar', 'paket', 'barang'])],
            'origin_zone_id' => ['required', 'integer', 'exists:zones,id'],
            'destination_zone_id' => ['required', 'integer', 'exists:zones,id'],
            'estimated_weight_kg' => ['nullable', 'numeric', 'min:0.5', 'max:100'],
            'estimated_item_cost_idr' => ['nullable', 'integer', 'min:0', 'max:5000000'],
            'promo_code' => ['nullable', 'string', 'max:24'],
        ];
    }
}
