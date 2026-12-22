<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrganizationSettingsRequest;
use App\Models\OrganizationSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrganizationSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => OrganizationSetting::current(),
        ]);
    }

    public function update(UpdateOrganizationSettingsRequest $request): RedirectResponse
    {
        $settings = OrganizationSetting::current();
        $data = $request->validated();

        $settings->update([
            'business_name' => $data['business_name'],
            'business_email' => $data['business_email'] ?? null,
            'business_phone' => $data['business_phone'] ?? null,
            'business_address' => $data['business_address'] ?? null,
            'website' => $data['website'] ?? null,
            'request_prefix' => strtoupper($data['request_prefix']),
            'default_due_days' => (int) $data['default_due_days'],
            'allow_customer_registration' => $request->boolean('allow_customer_registration'),
        ]);

        return back()->with('success', 'Organization settings saved.');
    }
}
