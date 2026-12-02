<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : $this->input('email'),
            'phone' => is_string($this->input('phone')) ? trim($this->input('phone')) : $this->input('phone'),
            'vehicle_type' => is_string($this->input('vehicle_type')) ? trim($this->input('vehicle_type')) : $this->input('vehicle_type'),
            'vehicle_plate' => is_string($this->input('vehicle_plate')) ? strtoupper(trim($this->input('vehicle_plate'))) : $this->input('vehicle_plate'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
            'vehicle_type' => ['required', 'string', 'min:3', 'max:100'],
            'vehicle_plate' => ['required', 'string', 'min:4', 'max:30'],
            'home_zone_id' => ['required', 'integer', 'exists:zones,id'],
        ];
    }
}
