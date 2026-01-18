<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneralSettingRequest extends FormRequest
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
            'company_name.*' => ['nullable', 'string', 'max:255'],

            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],

            'address.*' => ['nullable', 'string', 'max:255'],

            'google_map' => ['nullable', 'url', 'max:500'],

            'logo_header' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_footer' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_invoice' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'branches.*.city_ar' => ['nullable', 'string', 'max:255'],
            'branches.*.city_en' => ['nullable', 'string', 'max:255'],
            'branches.*.phone' => ['nullable', 'string', 'max:20'],
            'branches.*.whatsapp' => ['nullable', 'string', 'max:20'],
            'branches.*.email' => ['nullable', 'email', 'max:255'],
            'branches.*.location' => ['nullable', 'string', 'max:500'],
            'branches.*.address_ar' => ['nullable', 'string', 'max:500'],
            'branches.*.address_en' => ['nullable', 'string', 'max:500'],

            'commercial_register' => ['nullable', 'string', 'max:100'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'tax_percentage' => ['nullable', 'numeric', 'between:0,100'],

            'social_links.*.icon' => ['nullable', 'string', 'max:100'],
            'social_links.*.url' => ['nullable', 'url', 'max:255'],

            'features.*.icon' => ['nullable', 'string', 'max:100'],
            'features.*.ar' => ['nullable', 'string', 'max:255'],
            'features.*.en' => ['nullable', 'string', 'max:255'],

            'video_link' => ['nullable', 'url', 'max:255'],
            'video_background' => ['nullable', 'mimes:mp4,webm,ogg', 'max:10240'],
        ];
    }
}
