<?php

declare(strict_types=1);

use App\Models\User;

beforeEach(function (): void {
    $this->withHeader('Referer', 'http://localhost:5173');
});

it('faz login com credenciais válidas', function (): void {
    $user = User::factory()->create(['password' => 'senha-correta']);

    $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'senha-correta',
    ])
        ->assertOk()
        ->assertJsonPath('user.email', $user->email)
        ->assertJsonPath('permissions', [])
        ->assertJsonMissingPath('user.password');

    $this->assertAuthenticatedAs($user);
});

it('recusa senha errada com 422', function (): void {
    $user = User::factory()->create(['password' => 'senha-correta']);

    $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'senha-errada',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('email');

    $this->assertGuest();
});

it('exige e-mail e senha', function (): void {
    $this->postJson('/api/v1/login', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'password']);
});

it('bloqueia após 5 tentativas erradas, mesmo com a senha certa', function (): void {
    $user = User::factory()->create(['password' => 'senha-correta']);

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'senha-errada',
        ])->assertStatus(422);
    }

    $this->postJson('/api/v1/login', [
        'email' => $user->email,
        'password' => 'senha-correta',
    ])->assertStatus(429);

    $this->assertGuest();
});

it('devolve 401 no /me sem login', function (): void {
    $this->getJson('/api/v1/me')->assertUnauthorized();
});

it('devolve o usuário e as permissões no /me', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('permissions', []);
});

it('faz logout', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/logout')
        ->assertNoContent();

    $this->assertGuest('web');
});

it('expira a sessão após 30 minutos sem uso', function (): void {
    expect(config('session.lifetime'))->toBe(30);
});
