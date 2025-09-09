<?php

use App\Models\Post;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;
use function Pest\Laravel\deleteJson;

it('lists posts (auth required)', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    getJson('/api/posts')
        ->assertOk()
        ->assertJsonStructure(['data']);
});

it('creates post', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $res = postJson('/api/posts', [
        'title' => 'Hello',
        'body' => 'Body',
        'status' => true,
    ])->assertOk();

    $res->assertJsonPath('title', 'Hello');
    $res->assertJsonPath('status', true);
});

it('shows a post', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    Sanctum::actingAs($user);

    getJson("/api/posts/{$post->id}")
        ->assertOk()
        ->assertJsonPath('id', $post->id);
});

it('returns 404 for missing post', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    getJson('/api/posts/999999')
        ->assertStatus(404)
        ->assertJsonPath('message', 'Ресурс не найден.');
});

it('updates post only by owner', function () {
    [$owner, $stranger] = User::factory()->count(2)->create();
    $post = Post::factory()->for($owner)->create(['title' => 'Old']);

    Sanctum::actingAs($stranger);
    putJson("/api/posts/{$post->id}", ['title' => 'Hack'])
        ->assertStatus(403)
        ->assertJsonPath('message', 'Доступ запрещён.');

    Sanctum::actingAs($owner);
    putJson("/api/posts/{$post->id}", ['title' => 'New'])
        ->assertOk()
        ->assertJsonPath('title', 'New');
});

it('deletes post only by owner', function () {
    [$owner, $stranger] = User::factory()->count(2)->create();
    $post = Post::factory()->for($owner)->create();

    Sanctum::actingAs($stranger);
    deleteJson("/api/posts/{$post->id}")
        ->assertStatus(403)
        ->assertJsonPath('message', 'Доступ запрещён.');

    Sanctum::actingAs($owner);
    deleteJson("/api/posts/{$post->id}")
        ->assertOk()
        ->assertJsonPath('message', 'Удалено.');
});

it('lists only active posts at /api/active', function () {
    $user = User::factory()->create();
    Post::factory()->for($user)->create(['status' => true]);
    Post::factory()->for($user)->create(['status' => false]);

    Sanctum::actingAs($user);
    $res = getJson('/api/active')->assertOk();
    $data = $res->json('data');
    expect(collect($data)->every(fn ($p) => $p['status'] === true))->toBeTrue();
});
