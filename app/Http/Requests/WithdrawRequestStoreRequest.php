<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawRequestStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isCourier();
    }

    public function rules(): array
    {
        return [
            'amount_idr' => ['required', 'integer', 'min:25000', 'max:10000000'],
            'bank_name' => ['required', 'string', 'min:2', 'max:100'],
            'account_number' => ['required', 'string', 'min:5', 'max:60', 'regex:/^[0-9A-Za-z\- ]+$/'],
            'account_holder' => ['required', 'string', 'min:2', 'max:120'],
        ];
    }
}
