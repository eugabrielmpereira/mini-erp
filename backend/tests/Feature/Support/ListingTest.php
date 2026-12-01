<?php

declare(strict_types=1);

use App\Http\Requests\ListRequest;
use App\Models\User;
use App\Support\Listing;
use Illuminate\Support\Facades\Route;

final class UserListTestRequest extends ListRequest
{
    protected function sortable(): array
    {
        return ['name', 'email', 'created_at'];
    }

    protected function defaultSort(): string
    {
        return 'name';
    }
}

beforeEach(function (): void {
    Route::get('/api/v1/_test/users', function (UserListTestRequest $request) {
        return Listing::response(Listing::paginate(User::query(), $request, ['name', 'email']));
    });
});

it('devolve { data, meta } com 15 itens por página por padrão', function (): void {
    User::factory()->count(20)->create();

    $this->getJson('/api/v1/_test/users')
        ->assertOk()
        ->assertJsonCount(15, 'data')
        ->assertJsonPath('meta.current_page', 1)
        ->assertJsonPath('meta.per_page', 15)
        ->assertJsonPath('meta.total', 20)
        ->assertJsonPath('meta.last_page', 2);
});

it('respeita per_page e page', function (): void {
    User::factory()->count(12)->create();

    $this->getJson('/api/v1/_test/users?per_page=5&page=2')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.last_page', 3);
});

it('busca por texto nas colunas permitidas', function (): void {
    User::factory()->create(['name' => 'Zuleica Prado', 'email' => 'zp@teste.com']);
    User::factory()->create(['name' => 'Bruno Costa', 'email' => 'bc@teste.com']);

    $this->getJson('/api/v1/_test/users?search=zuleica')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Zuleica Prado');
});

it('ordena pela coluna e direção pedidas', function (): void {
    User::factory()->create(['name' => 'Ana Lima']);
    User::factory()->create(['name' => 'Carlos Souza']);
    User::factory()->create(['name' => 'Bruno Costa']);

    $this->getJson('/api/v1/_test/users?sort=name&direction=desc')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Carlos Souza')
        ->assertJsonPath('data.2.name', 'Ana Lima');
});

it('usa os padrões quando os parâmetros vêm vazios', function (): void {
    User::factory()->count(3)->create();

    $this->getJson('/api/v1/_test/users?sort=&direction=&per_page=')
        ->assertOk()
        ->assertJsonPath('meta.per_page', 15);
});

it('recusa ordenação por coluna não permitida com 422 por campo', function (): void {
    $this->getJson('/api/v1/_test/users?sort=password')
        ->assertStatus(422)
        ->assertJsonStructure(['message', 'errors' => ['sort']]);
});

it('recusa per_page acima do limite e direção inválida', function (): void {
    $this->getJson('/api/v1/_test/users?per_page=500&direction=banana')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['per_page', 'direction']);
});
