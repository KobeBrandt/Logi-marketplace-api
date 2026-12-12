<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The query parameters every list endpoint shares.
 */
abstract class MarketplaceIndexRequest extends FormRequest
{
    public const DEFAULT_PER_PAGE = 25;

    public const MAX_PER_PAGE = 100;

    /**
     * Names of the text filters this endpoint supports.
     *
     * @return list<string>
     */
    abstract protected function filterNames(): array;

    /**
     * Values the sort parameter accepts.
     *
     * @return list<string>
     */
    protected function sortOptions(): array
    {
        return ['name', 'newest'];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            ...array_fill_keys($this->filterNames(), ['sometimes', 'nullable', 'string', 'max:100']),
            'sort' => ['sometimes', 'nullable', 'string', Rule::in($this->sortOptions())],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:'.self::MAX_PER_PAGE],
        ];
    }

    public function filters(): array
    {
        return $this->safe()->only($this->filterNames());
    }

    public function sort(): ?string
    {
        return $this->validated('sort');
    }

    public function page(): int
    {
        return (int) $this->validated('page', 1);
    }

    public function perPage(): int
    {
        return (int) $this->validated('per_page', self::DEFAULT_PER_PAGE);
    }
}
