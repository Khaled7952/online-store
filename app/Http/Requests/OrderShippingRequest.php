<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderShippingRequest extends FormRequest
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
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'user_email'     => 'required|email|max:150',
            'user_phone'     => 'required|string|max:20',
            'country_name'   => 'required|string|max:100',
            'governorate_id' => 'required|exists:governrates,id', // ✅ زي ما عندك بالضبط
            'city_id'        => 'required|exists:cities,id',      // ✅ طبيعي
            'street'         => 'required|string|max:150',
            'note'           => 'nullable|string|max:255',
            // 'payment_method'=>'required|string'
        ];
    }
}
