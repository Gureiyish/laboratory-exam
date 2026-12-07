<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows students and employees to update their profile', function (string $role) {
    $user = User::factory()->create([
        'role' => $role,
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Edit Profile');

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
    ]);
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
})->with(['student', 'employee', 'user']);

it('does not allow other roles to update a profile', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ])
        ->assertForbidden();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);
});

it('allows students and employees to change their password', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect(route('dashboard'));

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
})->with(['student', 'employee', 'user']);

it('requires a unique email and a confirmed password when changing profile credentials', function () {
    $user = User::factory()->create(['role' => 'student']);
    $otherUser = User::factory()->create(['email' => 'taken@example.com']);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => $otherUser->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'different-password',
        ])
        ->assertSessionHasErrors(['email', 'password']);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);
});
