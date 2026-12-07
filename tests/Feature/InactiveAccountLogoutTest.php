<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('logs out students and employees after their status is disabled in the database', function (string $role) {
    $user = User::factory()->create(['role' => $role]);
    $this->actingAs($user);

    DB::table('users')->where('id', $user->id)->update(['status' => 0]);

    $this->get(route('dashboard'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('danger', 'Your account is inactive. Please contact the administrator.');

    $this->assertGuest();
})->with(['student', 'employee']);
