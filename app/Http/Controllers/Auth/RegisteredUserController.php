<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        abort_unless(OrganizationSetting::current()->allow_customer_registration, 403, 'Customer registration is currently disabled.');

        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        abort_unless(OrganizationSetting::current()->allow_customer_registration, 403, 'Customer registration is currently disabled.');

        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'company' => $request->string('company')->toString() ?: null,
            'phone' => $request->string('phone')->toString() ?: null,
            'password' => $request->string('password')->toString(),
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome to ServiceFlow! Your customer account is ready.');
    }
}
