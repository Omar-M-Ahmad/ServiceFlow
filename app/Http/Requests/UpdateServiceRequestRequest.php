<?php

namespace App\Http\Requests;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\ServiceRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var ServiceRequest|null $serviceRequest */
        $serviceRequest = $this->route('serviceRequest');

        return $serviceRequest !== null && ($this->user()?->can('update', $serviceRequest) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();

        $rules = [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10', 'max:10000'],
            'service_category_id' => ['required', 'integer', Rule::exists('service_categories', 'id')],
            'priority' => ['required', Rule::enum(RequestPriority::class)],
            'due_date' => ['nullable', 'date'],
        ];

        if ($user?->isAgent()) {
            $rules['status'] = ['nullable', Rule::enum(RequestStatus::class)];
        }

        if ($user?->isAdmin()) {
            $rules['assigned_to'] = [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role', [UserRole::Admin->value, UserRole::Staff->value]),
            ];
        }

        return $rules;
    }
}
