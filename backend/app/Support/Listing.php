<?php

declare(strict_types=1);

namespace App\Support;

use App\Http\Requests\ListRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

final class Listing
{
    /**
     * Aplica busca, ordenação e paginação numa consulta.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $searchable  colunas onde a busca procura
     * @return LengthAwarePaginator<int, TModel>
     */
    public static function paginate(Builder $query, ListRequest $request, array $searchable = []): LengthAwarePaginator
    {
        $search = $request->search();

        if ($search !== null && $searchable !== []) {
            $query->where(function (Builder $inner) use ($search, $searchable): void {
                foreach ($searchable as $column) {
                    $inner->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }

        return $query
            ->orderBy($request->sortColumn(), $request->direction())
            ->paginate($request->perPage())
            ->withQueryString();
    }

    /**
     * Monta a resposta padrão { data, meta }.
     *
     * @param  LengthAwarePaginator<int, mixed>  $paginator
     */
    public static function response(LengthAwarePaginator $paginator): JsonResponse
    {
        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
