<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\postJson;
use function Pest\Laravel\getJson;

it('registers and returns token', function () {
    $res = postJson('/api/register', [
        'name' => 'Dima',
        'email' => 'dima@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertCreated();

    $res->assertJsonStructure(['token']);
    expect($res->json('token'))->toBeString();
});

it('fails register on validation', function () {
    postJson('/api/register', [
        'name' => '',
        'email' => 'not-email',
        'password' => '123',
        'password_confirmation' => '456',
    ])->assertStatus(422)
      ->assertJsonPath('message', 'Ошибка валидации.');
});

it('logins and returns token', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret123'),
    ]);

    $res = postJson('/api/login', [
        'email' => $user->email,
        'password' => 'secret123',
    ])->assertOk();

    $res->assertJsonStructure(['token']);
});

it('me requires auth', function () {
    getJson('/api/me')->assertStatus(401);
});
