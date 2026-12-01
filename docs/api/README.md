# API do Mini ERP

API REST em Laravel consumida pelo frontend React. Todas as rotas usam o prefixo `/api/v1`.

## Autenticação

A API usa o Laravel Sanctum em modo SPA, com cookie de sessão e proteção CSRF.

Fluxo de login:

1. `GET /sanctum/csrf-cookie` para obter o cookie `XSRF-TOKEN`.
2. `POST /api/v1/login` com `email` e `password`.
3. As próximas requisições enviam o cookie de sessão automaticamente.

| Método | Rota | Autenticada | Descrição |
|---|---|---|---|
| POST | `/api/v1/login` | Não | Autentica e inicia a sessão |
| POST | `/api/v1/logout` | Sim | Encerra a sessão (204) |
| GET | `/api/v1/me` | Sim | Usuário autenticado e permissões |

Regras de segurança:

- Após 5 tentativas de login erradas para o mesmo e-mail e IP, novas tentativas são bloqueadas por 60 segundos (429).
- A sessão expira após 30 minutos sem requisições (`SESSION_LIFETIME`).
- A mensagem de erro de login é genérica, para não revelar quais e-mails estão cadastrados.

## Listagens

Toda rota de listagem aceita os mesmos parâmetros de query string:

| Parâmetro | Tipo | Padrão | Regras |
|---|---|---|---|
| `search` | texto | - | Até 100 caracteres. Busca nas colunas definidas por cada recurso. |
| `sort` | texto | definido por recurso | Somente colunas permitidas pelo recurso. |
| `direction` | texto | `asc` | `asc` ou `desc`. |
| `per_page` | inteiro | 15 | Entre 1 e 100. |
| `page` | inteiro | 1 | A partir de 1. |

Parâmetros enviados vazios assumem o valor padrão.

Exemplo:

```
GET /api/v1/clientes?search=silva&sort=name&direction=desc&per_page=20&page=2
```

Resposta:

```json
{
  "data": [
    { "id": 1, "name": "Maria Silva" }
  ],
  "meta": {
    "current_page": 2,
    "per_page": 20,
    "total": 45,
    "last_page": 3
  }
}
```

### Como criar uma listagem no backend

1. Criar uma classe que estende `App\Http\Requests\ListRequest` e implementar `sortable()` (colunas permitidas para ordenação) e `defaultSort()`.
2. No controller, usar `App\Support\Listing`:

```php
public function index(ClienteListRequest $request): JsonResponse
{
    $paginator = Listing::paginate(Cliente::query(), $request, ['name', 'email']);

    return Listing::response($paginator);
}
```

O terceiro argumento de `paginate` define as colunas consultadas pelo parâmetro `search`.

## Erros

| Código | Significado |
|---|---|
| 401 | Não autenticado |
| 403 | Autenticado, sem permissão |
| 404 | Recurso ou rota inexistente |
| 419 | Token CSRF expirado ou ausente |
| 422 | Dados inválidos |
| 429 | Muitas tentativas |

Erros de validação (422) trazem as mensagens agrupadas por campo, para que a tela indique cada campo inválido:

```json
{
  "message": "The selected sort is invalid.",
  "errors": {
    "sort": ["The selected sort is invalid."]
  }
}
```
