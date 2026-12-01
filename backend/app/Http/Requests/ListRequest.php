<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ListRequest extends FormRequest
{
    private const DEFAULT_PER_PAGE = 15;

    private const MAX_PER_PAGE = 100;

    /**
     * Colunas que podem ser usadas na ordenação.
     *
     * @return list<string>
     */
    abstract protected function sortable(): array;

    abstract protected function defaultSort(): string;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', Rule::in($this->sortable())],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.self::MAX_PER_PAGE],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function search(): ?string
    {
        $search = $this->string('search')->trim()->toString();

        return $search === '' ? null : $search;
    }

    public function sortColumn(): string
    {
        return $this->filled('sort') ? $this->string('sort')->toString() : $this->defaultSort();
    }

    /**
     * @return 'asc'|'desc'
     */
    public function direction(): string
    {
        return $this->input('direction') === 'desc' ? 'desc' : 'asc';
    }

    public function perPage(): int
    {
        return $this->filled('per_page') ? $this->integer('per_page') : self::DEFAULT_PER_PAGE;
    }
}
