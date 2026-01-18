<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShippingRequest extends FormRequest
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
            'sender_id'             => ['required', 'string', 'max:100'],
            'sender_name'           => ['required', 'string', 'max:255'],
            'sender_email'          => ['nullable', 'email', 'max:255'],
            'sender_phone'          => ['required', 'string', 'max:20'],
            'sender_country'        => ['nullable', 'string', 'max:5'],
            'sender_governorate'    => ['nullable', 'string', 'max:255'],
            'sender_city'           => ['required', 'string', 'max:255'],
            'sender_district'       => ['nullable', 'string', 'max:255'],
            'sender_street'         => ['required', 'string', 'max:255'],
            'sender_building_no'    => ['nullable', 'string', 'max:50'],
            'sender_postcode'       => ['nullable', 'string', 'max:20'],
            'sender_secondary_number' => ['nullable', 'string', 'max:20'],
            'sender_lat'            => ['nullable', 'numeric', 'between:-90,90'],
            'sender_lng'            => ['nullable', 'numeric', 'between:-180,180'],
            'shipping_provider'     => ['required', 'string', 'max:50'],
            'api_base_url'          => ['nullable', 'url', 'max:255'],
            'api_token'             => ['nullable', 'string'],
            'is_active'             => ['boolean'],
        ];
    }
}
