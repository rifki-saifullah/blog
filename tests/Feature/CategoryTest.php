<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('create new category', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post('/authors/categories/create', [
        'name' => 'Programmer'
    ]);

    $response->assertRedirect('/authors/categories/create');

    $this->assertDatabaseHas('categories', [
        'name' => 'Programmer',
    ]);
});
