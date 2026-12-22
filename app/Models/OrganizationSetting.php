<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'business_name',
    'business_email',
    'business_phone',
    'business_address',
    'website',
    'request_prefix',
    'default_due_days',
    'allow_customer_registration',
])]
class OrganizationSetting extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'default_due_days' => 'integer',
            'allow_customer_registration' => 'boolean',
        ];
    }

    /**
     * Retrieve the singleton organization settings record or create defaults.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'business_name' => config('app.name', 'ServiceFlow'),
            'business_email' => 'support@serviceflow.test',
            'request_prefix' => 'SF',
            'default_due_days' => 5,
            'allow_customer_registration' => true,
        ]);
    }
}
