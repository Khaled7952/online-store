<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ' :attribute field must be accepted.',
    'accepted_if' => ' :attribute field must be accepted when :other is :value.',
    'active_url' => ' :attribute field must be a valid URL.',
    'after' => ' :attribute field must be a date after :date.',
    'after_or_equal' => ' :attribute field must be a date after or equal to :date.',
    'alpha' => ' :attribute field must only contain letters.',
    'alpha_dash' => ' :attribute field must only contain letters, numbers, dashes, and underscores.',
    'alpha_num' => ' :attribute field must only contain letters and numbers.',
    'array' => ' :attribute field must be an array.',
    'ascii' => ' :attribute field must only contain single-byte alphanumeric characters and symbols.',
    'before' => ' :attribute field must be a date before :date.',
    'before_or_equal' => ' :attribute field must be a date before or equal to :date.',
    'between' => [
        'array' => ' :attribute field must have between :min and :max items.',
        'file' => ' :attribute field must be between :min and :max kilobytes.',
        'numeric' => ' :attribute field must be between :min and :max.',
        'string' => ' :attribute field must be between :min and :max characters.',
    ],
    'boolean' => ' :attribute field must be true or false.',
    'can' => ' :attribute field contains an unauthorized value.',
    'confirmed' => ' :attribute field confirmation does not match.',
    'contains' => ' :attribute field is missing a required value.',
    'current_password' => ' password is incorrect.',
    'date' => ' :attribute field must be a valid date.',
    'date_equals' => ' :attribute field must be a date equal to :date.',
    'date_format' => ' :attribute field must match the format :format.',
    'decimal' => ' :attribute field must have :decimal decimal places.',
    'declined' => ' :attribute field must be declined.',
    'declined_if' => ' :attribute field must be declined when :other is :value.',
    'different' => ' :attribute field and :other must be different.',
    'digits' => ' :attribute field must be :digits digits.',
    'digits_between' => ' :attribute field must be between :min and :max digits.',
    'dimensions' => ' :attribute field has invalid image dimensions.',
    'distinct' => ' :attribute field has a duplicate value.',
    'doesnt_end_with' => ' :attribute field must not end with one of the following: :values.',
    'doesnt_start_with' => ' :attribute field must not start with one of the following: :values.',
    'email' => ' :attribute field must be a valid email address.',
    'ends_with' => ' :attribute field must end with one of the following: :values.',
    'enum' => ' selected :attribute is invalid.',
    'exists' => ' selected :attribute is invalid.',
    'extensions' => ' :attribute field must have one of the following extensions: :values.',
    'file' => ' :attribute field must be a file.',
    'filled' => ' :attribute field must have a value.',
    'gt' => [
        'array' => ' :attribute field must have more than :value items.',
        'file' => ' :attribute field must be greater than :value kilobytes.',
        'numeric' => ' :attribute field must be greater than :value.',
        'string' => ' :attribute field must be greater than :value characters.',
    ],
    'gte' => [
        'array' => ' :attribute field must have :value items or more.',
        'file' => ' :attribute field must be greater than or equal to :value kilobytes.',
        'numeric' => ' :attribute field must be greater than or equal to :value.',
        'string' => ' :attribute field must be greater than or equal to :value characters.',
    ],
    'hex_color' => ' :attribute field must be a valid hexadecimal color.',
    'image' => ' :attribute field must be an image.',
    'in' => ' selected :attribute is invalid.',
    'in_array' => ' :attribute field must exist in :other.',
    'integer' => ' :attribute field must be an integer.',
    'ip' => ' :attribute field must be a valid IP address.',
    'ipv4' => ' :attribute field must be a valid IPv4 address.',
    'ipv6' => ' :attribute field must be a valid IPv6 address.',
    'json' => ' :attribute field must be a valid JSON string.',
    'list' => ' :attribute field must be a list.',
    'lowercase' => ' :attribute field must be lowercase.',
    'lt' => [
        'array' => ' :attribute field must have less than :value items.',
        'file' => ' :attribute field must be less than :value kilobytes.',
        'numeric' => ' :attribute field must be less than :value.',
        'string' => ' :attribute field must be less than :value characters.',
    ],
    'lte' => [
        'array' => ' :attribute field must not have more than :value items.',
        'file' => ' :attribute field must be less than or equal to :value kilobytes.',
        'numeric' => ' :attribute field must be less than or equal to :value.',
        'string' => ' :attribute field must be less than or equal to :value characters.',
    ],
    'mac_address' => ' :attribute field must be a valid MAC address.',
    'max' => [
        'array' => ' :attribute field must not have more than :max items.',
        'file' => ' :attribute field must not be greater than :max kilobytes.',
        'numeric' => ' :attribute field must not be greater than :max.',
        'string' => ' :attribute field must not be greater than :max characters.',
    ],
    'max_digits' => ' :attribute field must not have more than :max digits.',
    'mimes' => ' :attribute field must be a file of type: :values.',
    'mimetypes' => ' :attribute field must be a file of type: :values.',
    'min' => [
        'array' => ' :attribute field must have at least :min items.',
        'file' => ' :attribute field must be at least :min kilobytes.',
        'numeric' => ' :attribute field must be at least :min.',
        'string' => ' :attribute field must be at least :min characters.',
    ],
    'min_digits' => ' :attribute field must have at least :min digits.',
    'missing' => ' :attribute field must be missing.',
    'missing_if' => ' :attribute field must be missing when :other is :value.',
    'missing_unless' => ' :attribute field must be missing unless :other is :value.',
    'missing_with' => ' :attribute field must be missing when :values is present.',
    'missing_with_all' => ' :attribute field must be missing when :values are present.',
    'multiple_of' => ' :attribute field must be a multiple of :value.',
    'not_in' => ' selected :attribute is invalid.',
    'not_regex' => ' :attribute field format is invalid.',
    'numeric' => ' :attribute field must be a number.',
    'password' => [
        'letters' => ' :attribute field must contain at least one letter.',
        'mixed' => ' :attribute field must contain at least one uppercase and one lowercase letter.',
        'numbers' => ' :attribute field must contain at least one number.',
        'symbols' => ' :attribute field must contain at least one symbol.',
        'uncompromised' => ' given :attribute has appeared in a data leak. Please choose a different :attribute.',
    ],
    'present' => ' :attribute field must be present.',
    'present_if' => ' :attribute field must be present when :other is :value.',
    'present_unless' => ' :attribute field must be present unless :other is :value.',
    'present_with' => ' :attribute field must be present when :values is present.',
    'present_with_all' => ' :attribute field must be present when :values are present.',
    'prohibited' => ' :attribute field is prohibited.',
    'prohibited_if' => ' :attribute field is prohibited when :other is :value.',
    'prohibited_unless' => ' :attribute field is prohibited unless :other is in :values.',
    'prohibits' => ' :attribute field prohibits :other from being present.',
    'regex' => ' :attribute field format is invalid.',
    'required' => ' :attribute field is required.',
    'required_array_keys' => ' :attribute field must contain entries for: :values.',
    'required_if' => ' :attribute field is required when :other is :value.',
    'required_if_accepted' => ' :attribute field is required when :other is accepted.',
    'required_if_declined' => ' :attribute field is required when :other is declined.',
    'required_unless' => ' :attribute field is required unless :other is in :values.',
    'required_with' => ' :attribute field is required when :values is present.',
    'required_with_all' => ' :attribute field is required when :values are present.',
    'required_without' => ' :attribute field is required when :values is not present.',
    'required_without_all' => ' :attribute field is required when none of :values are present.',
    'same' => ' :attribute field must match :other.',
    'size' => [
        'array' => ' :attribute field must contain :size items.',
        'file' => ' :attribute field must be :size kilobytes.',
        'numeric' => ' :attribute field must be :size.',
        'string' => ' :attribute field must be :size characters.',
    ],
    'starts_with' => ' :attribute field must start with one of the following: :values.',
    'string' => ' :attribute field must be a string.',
    'timezone' => ' :attribute field must be a valid timezone.',
    'unique' => ' :attribute has already been taken.',
    'uploaded' => ' :attribute failed to upload.',
    'uppercase' => ' :attribute field must be uppercase.',
    'url' => ' :attribute field must be a valid URL.',
    'ulid' => ' :attribute field must be a valid ULID.',
    'uuid' => ' :attribute field must be a valid UUID.',
    'icon' => 'Icon',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
        'g-recaptcha-response' => [
            'required' => 'you should first check you are not a robot',
        ],
        'email' => [
            'required' => 'email is required',
        ],
        'password' => [
            'required' => 'password is required',
        ],
        'code' => [
            'required' => 'otp is required',
            'min' => 'Otp must have 5 numbers at least',
        ],

        'name' => [
            'required' => 'Name is required',
            'string' => 'Name must be text only',
            'max' => 'Name must not exceed :max characters',
        ],

        'email' => [
            'required' => 'Email is required',
            'email' => 'Please enter a valid email address',
            'unique' => 'This email is already registered',
        ],

        'password' => [
            'required' => 'Password is required',
            'string' => 'Password must be text',
            'min' => 'Password must be at least :min characters',
            'confirmed' => 'Password confirmation does not match',
            'regex' => 'Password must contain at least one letter and one symbol (@$!%*#?&)',
        ],
        'password_confirmation' => [
            'required_with' => 'Password confirmation is required when password is present',
            'same' => 'Password confirmation must match the password',
        ],

        'type' => [
            'required' => 'Role selection is required',
            'exists' => 'The selected role is invalid',
        ],

        'logo' => [
            'required' => 'Logo is required',
            'image' => 'Logo must be an image',
            'mimes' => 'Logo must be a file of type: :values',
            'max' => 'Logo must not be greater than :max kilobytes',
        ],
        'value.*.ar' => [
            'required' => 'The attribute value in Arabic is required',
        ],
        'value.*.en' => [
            'required' => 'The attribute value in English is required',
        ],
        'name_ar' => [
            'required' => 'Name (Arabic) is required.',
            'string' => 'Name (Arabic) must be a string.',
            'max' => 'Name (Arabic) must not exceed 80 characters.',
        ],
        'name_en' => [
            'required' => 'Name (English) is required.',
            'string' => 'Name (English) must be a string.',
            'max' => 'Name (English) must not exceed 80 characters.',
        ],
        'slug' => [
            'required' => 'Slug is required.',
            'string' => 'Slug must be a string.',
            'max' => 'Slug must not exceed 255 characters.',
            'unique' => 'This slug has already been taken.',
        ],
        'desc_ar' => [
            'required' => 'The Arabic description is required.',
            'string' => 'The Arabic description must be a valid text.',
            'max' => 'The Arabic description may not be greater than :max characters.',
        ],

        'desc_en' => [
            'required' => 'The English description is required.',
            'string' => 'The English description must be a valid text.',
            'max' => 'The English description may not be greater than :max characters.',
        ],

        'small_desc_ar' => [
            'required' => 'Short description (Arabic) is required.',
            'string' => 'Short description (Arabic) must be a string.',
            'max' => 'Short description (Arabic) must not exceed 150 characters.',
        ],
        'small_desc_en' => [
            'required' => 'Short description (English) is required.',
            'string' => 'Short description (English) must be a string.',
            'max' => 'Short description (English) must not exceed 150 characters.',
        ],
        'track_order_id' => [
            'required' => 'Order ID is required.',
            'string' => 'Order ID must be a valid string.',
        ],

        'sku' => [
            'required' => 'Product SKU is required.',
            'string' => 'Product SKU must be a string.',
            'max' => 'Product SKU must not exceed 30 characters.',
        ],
        'category_id' => [
            'required' => 'Category is required.',
            'exists' => 'The selected category is invalid.',
        ],
        'brand_id' => [
            'exists' => 'The selected brand is invalid.',
        ],
        'available_for' => [
            'required' => 'Available date is required.',
            'date' => 'Available date must be a valid date.',
        ],
        'has_variants' => [
            'required' => 'You must specify if the product has variants.',
            'in' => 'The selected value for variants is invalid.',
        ],
        'manage_stock' => [
            'required' => 'You must specify if stock management is enabled.',
            'in' => 'The selected value for manage stock is invalid.',
        ],
        'has_discount' => [
            'required' => 'You must specify if the product has a discount.',
            'in' => 'The selected value for discount is invalid.',
        ],

        'meta_title_ar' => [
            'max' => 'Meta title (Arabic) must not exceed 60 characters.',
        ],
        'meta_title_en' => [
            'max' => 'Meta title (English) must not exceed 60 characters.',
        ],
        'meta_description_ar' => [
            'max' => 'Meta description (Arabic) must not exceed 160 characters.',
        ],
        'meta_description_en' => [
            'max' => 'Meta description (English) must not exceed 160 characters.',
        ],

        'tags.*.ar' => [
            'required' => 'Arabic name is required.',
            'string' => 'Arabic name must be a valid string.',
            'max' => 'Arabic name must not exceed :max characters.',
            'unique' => 'Arabic name has already been taken.',
        ],

        'tags.*.en' => [
            'required' => 'English name is required.',
            'string' => 'English name must be a valid string.',
            'max' => 'English name must not exceed :max characters.',
            'unique' => 'English name has already been taken.',
        ],

        'name' => [
            'required' => 'The name field is required.',
            'string' => 'The name must be a valid string.',
            'max' => 'The name must not exceed 255 characters.',
        ],

        'mobile' => [
            'required' => 'The mobile number is required.',
            'regex' => 'The mobile number must start with 05 and contain only digits.',
            'size' => 'The mobile number must be exactly 10 digits.',
            'unique' => 'This mobile number has already been registered.',
        ],

        'password' => [
            'required' => 'The password field is required.',
            'string' => 'The password must be a valid string.',
            'min' => 'The password must be at least 8 characters long.',
            'confirmed' => 'The password confirmation does not match.',
        ],

        'country_id' => [
            'required' => 'Please select a country.',
            'exists' => 'The selected country is invalid.',
        ],

        'governorate_id' => [
            'required' => 'Please select a governorate.',
            'exists' => 'The selected governorate is invalid.',
        ],

        'city_id' => [
            'required' => 'Please select a city.',
            'exists' => 'The selected city is invalid.',
        ],

        'terms' => [
            'in' => 'You must accept the terms and conditions.',
        ],

        'otp' => [
            'required' => 'The verification code sent to your phone is required.',
            'numeric' => 'The verification code must contain only numbers.',
            'digits' => 'The verification code must be 5 digits long.',
            'invalid' => 'Invalid or expired verification code.',
        ],

        'title.ar' => [
            'required' => 'The Arabic title is required.',
            'string' => 'The Arabic title must be a text.',
            'min' => 'The Arabic title must be at least :min characters.',
            'max' => 'The Arabic title must not exceed :max characters.',
        ],

        'title.en' => [
            'required' => 'The English title is required.',
            'string' => 'The English title must be a text.',
            'min' => 'The English title must be at least :min characters.',
            'max' => 'The English title must not exceed :max characters.',
        ],

        'content.ar' => [
            'required' => 'The Arabic content is required.',
            'string' => 'The Arabic content must be a text.',
            'min' => 'The Arabic content must be at least :min characters.',
        ],

        'content.en' => [
            'required' => 'The English content is required.',
            'string' => 'The English content must be a text.',
            'min' => 'The English content must be at least :min characters.',
        ],

        'image' => [
            'nullable' => 'Uploading an image is optional.',
            'image' => 'The file must be a valid image.',
            'mimes' => 'The image must be of type: jpeg, png, jpg, gif, svg.',
            'max' => 'The image size must not exceed :max kilobytes.',
        ],

        'meta_title' => [
            'nullable' => 'Meta title is optional.',
            'string' => 'Meta title must be a text.',
            'max' => 'Meta title must not exceed :max characters.',
        ],

        'meta_description' => [
            'nullable' => 'Meta description is optional.',
            'string' => 'Meta description must be a text.',
            'max' => 'Meta description must not exceed :max characters.',
        ],

        'meta_keywords' => [
            'nullable' => 'Meta keywords are optional.',
            'string' => 'Meta keywords must be a text.',
            'max' => 'Meta keywords must not exceed :max characters.',
        ],

        'first_name' => [
            'required' => 'First name is required.',
            'string' => 'First name must be a string.',
        ],

        'last_name' => [
            'required' => 'Last name is required.',
            'string' => 'Last name must be a string.',
        ],

        'user_email' => [
            'required' => 'Email address is required.',
            'email' => 'Please enter a valid email address.',
        ],

        'user_phone' => [
            'required' => 'Phone number is required.',
            'string' => 'Phone number must be a string.',
        ],

        'country_id' => [
            'required' => 'Country is required.',
            'exists' => 'The selected country does not exist.',
        ],

        'governorate_id' => [
            'required' => 'Governorate is required.',
            'exists' => 'The selected governorate does not exist.',
        ],

        'city_id' => [
            'required' => 'City is required.',
            'exists' => 'The selected city does not exist.',
        ],

        'street' => [
            'required' => 'Street name is required.',
            'string' => 'Street name must be a string.',
        ],

        'note' => [
            'nullable' => 'Note is optional.',
            'string' => 'Note must be a string.',
        ],
        'weight' => [
            'required' => 'The weight is required.',
            'numeric' => 'The weight must be a number.',
            'min' => 'The weight must be at least 0.1 kg.',
            'max' => 'The weight may not exceed 1000 kg.',
        ],

        'length' => [
            'required' => 'The length is required.',
            'numeric' => 'The length must be a number.',
            'min' => 'The length must be at least 0.1 cm.',
            'max' => 'The length may not exceed 300 cm.',
        ],

        'width' => [
            'required' => 'The width is required.',
            'numeric' => 'The width must be a number.',
            'min' => 'The width must be at least 0.1 cm.',
            'max' => 'The width may not exceed 300 cm.',
        ],

        'height' => [
            'required' => 'The height is required.',
            'numeric' => 'The height must be a number.',
            'min' => 'The height must be at least 0.1 cm.',
            'max' => 'The height may not exceed 300 cm.',
        ],

        'company_name.en' => [
            'string' => 'Company name (English) must be a valid string.',
            'max' => 'Company name (English) must not exceed 255 characters.',
        ],

        'company_name.ar' => [
            'string' => 'Company name (Arabic) must be a valid string.',
            'max' => 'Company name (Arabic) must not exceed 255 characters.',
        ],

        'email' => [
            'email' => 'Email address is invalid.',
            'max' => 'Email address must not exceed 255 characters.',
        ],

        'phone' => [
            'string' => 'Phone number must be a valid string.',
            'max' => 'Phone number must not exceed 20 characters.',
        ],

        'whatsapp' => [
            'string' => 'WhatsApp number must be a valid string.',
            'max' => 'WhatsApp number must not exceed 20 characters.',
        ],

        'address.en' => [
            'string' => 'Address (English) must be a valid string.',
            'max' => 'Address (English) must not exceed 255 characters.',
        ],

        'address.ar' => [
            'string' => 'Address (Arabic) must be a valid string.',
            'max' => 'Address (Arabic) must not exceed 255 characters.',
        ],

        'google_map' => [
            'url' => 'Google Maps link is invalid.',
            'max' => 'Google Maps link must not exceed 500 characters.',
        ],

        'logo_header' => [
            'image' => 'Header logo must be an image file.',
            'mimes' => 'Header logo must be in JPG, PNG, or WEBP format.',
            'max' => 'Header logo size must not exceed 2 MB.',
        ],

        'logo_footer' => [
            'image' => 'Footer logo must be an image file.',
            'mimes' => 'Footer logo must be in JPG, PNG, or WEBP format.',
            'max' => 'Footer logo size must not exceed 2 MB.',
        ],

        'logo_invoice' => [
            'image' => 'Invoice logo must be an image file.',
            'mimes' => 'Invoice logo must be in JPG, PNG, or WEBP format.',
            'max' => 'Invoice logo size must not exceed 2 MB.',
        ],

        'branches.*.number' => [
            'string' => 'Branch number must be a valid string.',
            'max' => 'Branch number must not exceed 50 characters.',
        ],

        'branches.*.ar' => [
            'string' => 'Branch name (Arabic) must be a valid string.',
            'max' => 'Branch name (Arabic) must not exceed 255 characters.',
        ],

        'branches.*.en' => [
            'string' => 'Branch name (English) must be a valid string.',
            'max' => 'Branch name (English) must not exceed 255 characters.',
        ],

        'branches.*.phone' => [
            'string' => 'Branch phone number must be a valid string.',
            'max' => 'Branch phone number must not exceed 20 characters.',
        ],

        'branches.*.location' => [
            'string' => 'Branch location must be a valid string.',
            'max' => 'Branch location must not exceed 500 characters.',
        ],

        'commercial_register' => [
            'string' => 'Commercial register must be a valid string.',
            'max' => 'Commercial register must not exceed 100 characters.',
        ],

        'tax_number' => [
            'string' => 'Tax number must be a valid string.',
            'max' => 'Tax number must not exceed 100 characters.',
        ],

        'tax_percentage' => [
            'numeric' => 'Tax percentage must be a valid number.',
            'between' => 'Tax percentage must be between 0 and 100.',
        ],

        'social_links.*.icon' => [
            'string' => 'Social media icon must be a valid string.',
            'max' => 'Social media icon must not exceed 100 characters.',
        ],

        'social_links.*.url' => [
            'url' => 'Social media link must be a valid URL.',
            'max' => 'Social media link must not exceed 255 characters.',
        ],

        'features.*.icon' => [
            'string' => 'Feature icon must be a valid string.',
            'max' => 'Feature icon must not exceed 100 characters.',
        ],

        'features.*.ar' => [
            'string' => 'Feature description (Arabic) must be a valid string.',
            'max' => 'Feature description (Arabic) must not exceed 255 characters.',
        ],

        'features.*.en' => [
            'string' => 'Feature description (English) must be a valid string.',
            'max' => 'Feature description (English) must not exceed 255 characters.',
        ],

        'video_link' => [
            'url' => 'Video link must be a valid URL.',
            'max' => 'Video link must not exceed 255 characters.',
        ],

        'video_background' => [
            'mimes' => 'Video must be in MP4, WEBM, or OGG format.',
            'max' => 'Video size must not exceed 10 MB.',
        ],

        'sender_id' => [
            'required' => 'Sender ID is required.',
            'string' => 'Sender ID must be a valid string.',
            'max' => 'Sender ID must not exceed 100 characters.',
        ],

        'sender_name' => [
            'required' => 'Sender name is required.',
            'string' => 'Sender name must be a valid string.',
            'max' => 'Sender name must not exceed 255 characters.',
        ],

        'sender_email' => [
            'email' => 'Sender email must be a valid email address.',
            'max' => 'Sender email must not exceed 255 characters.',
        ],

        'sender_phone' => [
            'required' => 'Sender phone number is required.',
            'string' => 'Sender phone number must be a valid string.',
            'max' => 'Sender phone number must not exceed 20 characters.',
        ],

        'sender_country' => [
            'string' => 'Sender country must be a valid string.',
            'max' => 'Sender country code must not exceed 5 characters.',
        ],

        'sender_governorate' => [
            'string' => 'Governorate name must be a valid string.',
            'max' => 'Governorate name must not exceed 255 characters.',
        ],

        'sender_city' => [
            'required' => 'Sender city is required.',
            'string' => 'Sender city must be a valid string.',
            'max' => 'Sender city must not exceed 255 characters.',
        ],

        'sender_district' => [
            'string' => 'District name must be a valid string.',
            'max' => 'District name must not exceed 255 characters.',
        ],

        'sender_street' => [
            'required' => 'Sender street is required.',
            'string' => 'Sender street must be a valid string.',
            'max' => 'Sender street must not exceed 255 characters.',
        ],

        'sender_building_no' => [
            'string' => 'Building number must be a valid string.',
            'max' => 'Building number must not exceed 50 characters.',
        ],

        'sender_postcode' => [
            'string' => 'Postcode must be a valid string.',
            'max' => 'Postcode must not exceed 20 characters.',
        ],

        'sender_secondary_number' => [
            'string' => 'Secondary number must be a valid string.',
            'max' => 'Secondary number must not exceed 20 characters.',
        ],

        'sender_lat' => [
            'numeric' => 'Latitude must be a valid number.',
            'between' => 'Latitude must be between -90 and 90.',
        ],

        'sender_lng' => [
            'numeric' => 'Longitude must be a valid number.',
            'between' => 'Longitude must be between -180 and 180.',
        ],

        'shipping_provider' => [
            'required' => 'Shipping provider is required.',
            'string' => 'Shipping provider must be a valid string.',
            'max' => 'Shipping provider must not exceed 50 characters.',
        ],

        'api_base_url' => [
            'url' => 'API base URL must be a valid URL.',
            'max' => 'API base URL must not exceed 255 characters.',
        ],

        'api_token' => [
            'string' => 'API token must be a valid string.',
        ],

        'is_active' => [
            'boolean' => 'Activation field must be true or false.',
        ],
        'status' => [
            'required' => 'Status field is required.',
            'string' => 'Status must be a valid string.',
            'in' => 'Status must be either test or live.',
        ],

        'base_url' => [
            'required' => 'Base URL is required.',
            'url' => 'Base URL must be a valid URL.',
            'max' => 'Base URL may not exceed 255 characters.',
        ],

        'hmac' => [
            'string' => 'HMAC must be a valid string.',
            'max' => 'HMAC may not exceed 255 characters.',
        ],

        'api_key' => [
            'string' => 'API key must be a valid string.',
        ],

        'secret_key' => [
            'string' => 'Secret key must be a valid string.',
        ],

        'public_key' => [
            'string' => 'Public key must be a valid string.',
        ],

        'integration_id' => [
            'string' => 'Integration ID must be a valid string.',
            'max' => 'Integration ID may not exceed 100 characters.',
        ],

        'iframe_id' => [
            'string' => 'Iframe ID must be a valid string.',
            'max' => 'Iframe ID may not exceed 100 characters.',
        ],

        'attributes' => [
            'banners.*.image' => 'banner image',
        ],

        'menus' => [
            'required' => 'The menu list is required.',
            'array' => 'The menu list must be an array.',
        ],

        'menus.*.name' => [
            'required' => 'The menu name is required.',
            'string' => 'The menu name must be a valid string.',
            'max' => 'The menu name must not exceed 255 characters.',
        ],

        'menus.*.url' => [
            'required' => 'The menu URL is required.',
            'string' => 'The menu URL must be a valid string.',
            'max' => 'The menu URL must not exceed 255 characters.',
        ],

        'menus.*.target' => [
            'required' => 'The link target is required.',
            'in' => 'The link target must be either "_self" or "_blank".',
        ],

        'menus.*.order' => [
            'integer' => 'The menu order must be an integer.',
            'nullable' => 'The menu order field may be left empty.',
        ],

        'menus.*.is_active' => [
            'boolean' => 'The active status must be true or false.',
        ],

        'menus.*.parent_id' => [
            'integer' => 'The parent ID must be an integer.',
            'exists' => 'The selected parent menu does not exist.',
            'nullable' => 'The parent ID may be left empty.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'name' => 'الاسم',
        'username' => 'اسم المُستخدم',
        'email' => 'البريد الالكتروني',
        'first_name' => 'الاسم الأول',
        'last_name' => 'اسم العائلة',
        'password' => 'كلمة السر',
        'password_confirmation' => 'تأكيد كلمة السر',
        'city' => 'المدينة',
        'country' => 'الدولة',
        'address' => 'عنوان السكن',
        'phone' => 'الهاتف',
        'mobile' => 'الجوال',
        'age' => 'العمر',
        'sex' => 'الجنس',
        'gender' => 'النوع',
        'day' => 'اليوم',
        'month' => 'الشهر',
        'year' => 'السنة',
        'hour' => 'ساعة',
        'minute' => 'دقيقة',
        'second' => 'ثانية',
        'title' => 'العنوان',
        'content' => 'المُحتوى',
        'description' => 'الوصف',
        'excerpt' => 'المُلخص',
        'date' => 'التاريخ',
        'time' => 'الوقت',
        'available' => 'مُتاح',
        'size' => 'الحجم',
        'color' => 'اللون',
        'quantity' => 'الكميه',
        'descount' => 'الخصم',
        'price' => 'السعر',
        'category_id' => 'القسم',
        'minimum_withdrawal_amount' => 'الحد الادنى  للسحب',
        'maximum_withdrawal_amount' => 'الحد الاقصى للسحب ',
        'the_lowest_amount_in_the_account' => 'الحد الادنى للمبلغ المتبقي في الحساب',
        'method ' => 'وسيله الدفع',
        'governorate_id' => 'المحافظه',
        'city_id' => 'المدينه',
        'health_certificate' => 'الشهاده الصحيه',
        'terms' => 'الموافقه علي الشروط مطلوبه',
        'otp' => 'رمز التحقق',
        'method' => 'وسيله السحب',
        'body' => 'المحتوى',
    ],

    'attributes' => [
        'role.en' => 'Role Name With English',
        'role.ar' => 'Role Name With Arbic',
        'permessions' => 'permessions',
        'name.en' => 'Name In English',
        'name.ar' => 'Name In Arabic',
        'code' => 'Coupon Code',
        'discount_value' => 'Discount Value',
        'discount_type' => 'Discount Type',
        'start_date' => 'Start Date',
        'end_date' => 'End Date',
        'limit' => 'Usage Limit',
        'is_active' => 'Status',
        'min_cart_value' => 'Minimum Cart Value',
        'code_coupon' => 'Coupon Code',
    ],
];
