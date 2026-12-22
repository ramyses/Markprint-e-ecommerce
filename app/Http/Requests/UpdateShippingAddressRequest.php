<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShippingAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_street' => ['required', 'string', 'max:255'],
            'shipping_number' => ['nullable', 'string', 'max:30'],
            'shipping_complement' => ['nullable', 'string', 'max:255'],
            'shipping_district' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['required', 'string', 'size:2'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shipping_postal_code.required' => 'Informe o CEP.',
            'shipping_street.required' => 'Informe a rua.',
            'shipping_city.required' => 'Informe a cidade.',
            'shipping_state.required' => 'Informe o UF.',
            'shipping_state.size' => 'UF deve ter 2 letras.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('shipping_state')) {
            $this->merge([
                'shipping_state' => strtoupper((string) $this->input('shipping_state')),
            ]);
        }
    }
}
