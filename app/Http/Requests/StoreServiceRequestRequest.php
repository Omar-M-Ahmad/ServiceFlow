<?php

namespace App\Http\Requests;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\ServiceRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ServiceRequest::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $isAdmin = $this->user()?->isAdmin() ?? false;

        $rules = [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10', 'max:10000'],
            'service_category_id' => [
                'required',
                'integer',
                Rule::exists('service_categories', 'id')->where('is_active', true),
            ],
            'priority' => ['required', Rule::enum(RequestPriority::class)],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => [
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,csv,txt,png,jpg,jpeg,webp,zip',
            ],
        ];

        if ($isAdmin) {
            $rules['customer_id'] = [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Customer->value),
            ];
            $rules['assigned_to'] = [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role', [UserRole::Admin->value, UserRole::Staff->value]),
            ];
            $rules['status'] = ['nullable', Rule::enum(RequestStatus::class)];
        }

        return $rules;
    }
}
