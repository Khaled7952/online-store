<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:test,live'],
            'base_url' => ['required', 'url', 'max:255'],
            'hmac' => ['nullable', 'string', 'max:255'],
            'api_key' => ['nullable', 'string'],
            'secret_key' => ['nullable', 'string'],
            'public_key' => ['nullable', 'string'],
            'integration_id' => ['nullable', 'string', 'max:100'],
            'iframe_id' => ['nullable', 'string', 'max:100'],
        ];
    }
}
