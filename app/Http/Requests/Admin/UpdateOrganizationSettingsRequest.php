<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:150'],
            'business_email' => ['nullable', 'string', 'email', 'max:150'],
            'business_phone' => ['nullable', 'string', 'max:50'],
            'business_address' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'url', 'max:200'],
            'request_prefix' => ['required', 'string', 'alpha_num', 'min:2', 'max:6'],
            'default_due_days' => ['required', 'integer', 'min:1', 'max:90'],
            'allow_customer_registration' => ['nullable', 'boolean'],
        ];
    }
}
