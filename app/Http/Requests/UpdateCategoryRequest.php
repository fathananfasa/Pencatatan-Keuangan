<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['keywords' => $this->normalizeKeywords($this->input('keywords'))]);
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('categories')->ignore($category)->where(fn ($query) => $query->where('user_id', $this->user()->id)->where('type', $this->input('type')))],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'keywords' => ['nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array<int, string> */
    private function normalizeKeywords(mixed $keywords): array
    {
        return array_values(array_unique(array_filter(array_map(fn (string $keyword): string => mb_strtolower(trim($keyword)), is_string($keywords) ? explode(',', $keywords) : []))));
    }
}
