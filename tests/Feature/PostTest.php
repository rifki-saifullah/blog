<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Faker\Provider\Lorem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('list of posts is displayed', function () {
    $response = $this->get('/');

    $response->assertRedirect('/posts');
});

test('create new post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $content = Lorem::paragraph(100);

    $response = $this
        ->actingAs($user)
        ->post('/authors/posts/create', [
            'title' => 'Hello World',
            'content' => $content,
            'publish' => true,
            'category_id' => $category->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/authors');

    $this->assertDatabaseHas('posts', [
        'title' => 'Hello World',
        'updated_content' => $content,
        'category_id' => $category->id,
        'is_published' => true,
    ]);
});

test('update post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $user->id, 'category_id' => $category->id,
    ]);

    $content = Lorem::paragraph(100);

    $response = $this
        ->actingAs($user)
        ->patch('/authors/posts/edit/' . $post->id, [
            'title' => 'Hello World',
            'content' => $content,
            'publish' => true,
            'category_id' => $category->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/authors');

    $this->assertDatabaseHas('posts', [
        'title' => 'Hello World',
        'updated_content' => $content,
        'category_id' => $category->id,
        'is_published' => true,
    ]);
});

test('delete post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->delete('/authors/posts/delete/' . $post->id);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/authors');

    $this->assertDatabaseMissing('posts', [
        'title' => 'Hello World',
    ]);
});
