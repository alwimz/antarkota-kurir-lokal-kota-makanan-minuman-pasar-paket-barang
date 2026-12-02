<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isCustomer();
    }

    public function rules(): array
    {
        $service = $this->input('service_type');
        $isTalangan = in_array($service, ['makanan', 'minuman', 'pasar'], true);

        return [
            'service_type' => ['required', 'string', Rule::in(['makanan', 'minuman', 'pasar', 'paket', 'barang'])],
            'payment_method' => ['required', 'string', Rule::in(['tunai_penjemput', 'cod_penerima', 'saldo_transfer'])],
            'origin_zone_id' => ['required', 'integer', 'exists:zones,id'],
            'destination_zone_id' => ['required', 'integer', 'exists:zones,id'],
            'pickup_address' => ['required', 'string', 'min:5', 'max:500'],
            'pickup_contact_name' => ['required', 'string', 'min:2', 'max:120'],
            'pickup_contact_phone' => ['required', 'string', 'min:8', 'max:25'],
            'dropoff_address' => ['required', 'string', 'min:5', 'max:500'],
            'recipient_name' => ['required', 'string', 'min:2', 'max:120'],
            'recipient_phone' => ['required', 'string', 'min:8', 'max:25'],
            'merchant_name' => ['nullable', 'string', 'max:150'],
            'package_description' => [$isTalangan ? 'nullable' : 'required', 'nullable', 'string', 'min:3', 'max:500'],
            'is_fragile' => ['nullable', 'boolean'],
            'estimated_weight_kg' => [$isTalangan ? 'nullable' : 'required', 'nullable', 'numeric', 'min:0.5', 'max:100'],
            'estimated_item_cost_idr' => ['nullable', 'integer', 'min:0', 'max:5000000'],
            'promo_code' => ['nullable', 'string', 'max:24'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
            'items' => [$isTalangan ? 'required' : 'nullable', 'array', $isTalangan ? 'min:1' : 'min:0', 'max:30'],
            'items.*.item_name' => ['required_with:items', 'string', 'min:1', 'max:150'],
            'items.*.qty' => ['required_with:items', 'integer', 'min:1', 'max:999'],
            'items.*.unit' => ['nullable', 'string', 'max:40'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.estimated_price_idr' => ['nullable', 'integer', 'min:0', 'max:5000000'],
        ];
    }
}
