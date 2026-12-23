<?php

use App\Enums\UserRole;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('landing page renders successfully for guests', function (): void {
    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('ServiceFlow')
        ->assertSee('Manage every customer request');
});

test('guests are redirected to login from protected routes', function (): void {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('requests.index'))->assertRedirect(route('login'));
    $this->get(route('admin.analytics'))->assertRedirect(route('login'));
});

test('new customer can register and lands on customer dashboard', function (): void {
    OrganizationSetting::current()->update(['allow_customer_registration' => true]);

    $response = $this->post(route('register'), [
        'name' => 'Sam Taylor',
        'email' => 'sam@example.com',
        'company' => 'Taylor Co',
        'phone' => '555-0100',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'sam@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::Customer);
    expect($user->company)->toBe('Taylor Co');
});

test('registration is blocked when disabled in organization settings', function (): void {
    OrganizationSetting::current()->update(['allow_customer_registration' => false]);

    $this->get(route('register'))->assertForbidden();
    $this->post(route('register'), [
        'name' => 'Blocked User',
        'email' => 'blocked@example.com',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ])->assertForbidden();
});

test('user can login and logout', function (): void {
    $user = User::factory()->customer()->create([
        'email' => 'client@example.com',
        'password' => 'secret-pass-1',
    ]);

    $this->post(route('login'), [
        'email' => 'client@example.com',
        'password' => 'secret-pass-1',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))->assertRedirect(route('landing'));
    $this->assertGuest();
});

test('inactive user cannot log in', function (): void {
    User::factory()->customer()->inactive()->create([
        'email' => 'inactive@example.com',
        'password' => 'secret-pass-1',
    ]);

    $this->post(route('login'), [
        'email' => 'inactive@example.com',
        'password' => 'secret-pass-1',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('user can update their profile details', function (): void {
    $user = User::factory()->customer()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'company' => 'New Company LLC',
            'phone' => '555-9999',
            'job_title' => 'Owner',
        ])
        ->assertRedirect();

    expect($user->fresh()->name)->toBe('Updated Name');
    expect($user->fresh()->company)->toBe('New Company LLC');
});

test('landing page hides registration calls to action when sign-up is disabled', function (): void {
    OrganizationSetting::current()->update(['allow_customer_registration' => false]);

    $this->get(route('landing'))
        ->assertOk()
        ->assertDontSee('Create customer account')
        ->assertDontSee('Get started free')
        ->assertSee('Sign in to workspace');
});
