<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TopupRequestStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isCourier();
    }

    public function rules(): array
    {
        return [
            'amount_idr' => ['required', 'integer', 'min:20000', 'max:10000000'],
            'bank_sender' => ['required', 'string', 'min:3', 'max:100'],
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
