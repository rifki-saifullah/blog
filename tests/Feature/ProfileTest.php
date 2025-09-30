<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/authors/profiles');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/authors/profiles', [
            'name' => 'updated',
            'email' => 'updated@mail.me',
            'about' => 'updated',
            'twitter' => 'updated',
            'linkedin' => 'updated',
            'instagram' => 'updated',
            'facebook' => 'updated',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/authors/profiles');

    $user->refresh();

    $this->assertSame('updated', $user->name);
    $this->assertSame('updated@mail.me', $user->email);
    $this->assertSame('updated', $user->about);
    $this->assertSame('updated', $user->twitter);
    $this->assertSame('updated', $user->instagram);
    $this->assertSame('updated', $user->linkedin);
    $this->assertSame('updated', $user->facebook);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/authors/profiles', [
            'name' => 'test',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/authors/profiles');

    $this->assertNotNull($user->refresh()->email_verified_at);
});
