<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;
use function Pest\Laravel\deleteJson;

it('creates comment for a post', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author)->create();

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $res = postJson("/api/posts/{$post->id}/comments", [
        'body' => 'Nice!',
        'status' => true,
    ])->assertOk();

    $res->assertJsonPath('body', 'Nice!');
    $res->assertJsonPath('status', true);
});

it('updates comment only by owner', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->for($owner)->create();
    $commentOwner = User::factory()->create();
    $comment = Comment::factory()
        ->for($post)
        ->for($commentOwner, 'user')
        ->create(['body' => 'Old']);

    $stranger = User::factory()->create();

    Sanctum::actingAs($stranger);
    putJson("/api/posts/{$post->id}/comments/{$comment->id}", ['body' => 'Hack'])
        ->assertStatus(403)
        ->assertJsonPath('message', 'Доступ запрещён.');

    Sanctum::actingAs($commentOwner);
    putJson("/api/posts/{$post->id}/comments/{$comment->id}", ['body' => 'New'])
        ->assertOk()
        ->assertJsonPath('body', 'New');
});

it('deletes comment only by owner', function () {
    $owner = User::factory()->create();
    $post = Post::factory()->for($owner)->create();
    $commentOwner = User::factory()->create();
    $comment = Comment::factory()
        ->for($post)
        ->for($commentOwner, 'user')
        ->create();

    $stranger = User::factory()->create();

    Sanctum::actingAs($stranger);
    deleteJson("/api/posts/{$post->id}/comments/{$comment->id}")
        ->assertStatus(403)
        ->assertJsonPath('message', 'Доступ запрещён.');

    Sanctum::actingAs($commentOwner);
    deleteJson("/api/posts/{$post->id}/comments/{$comment->id}")
        ->assertOk()
        ->assertJsonPath('message', 'Удалено.');
});
