<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetStocksRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dateFrom' => 'required|date_format:Y-m-d|after:yesterday|before:tomorrow',
            'limit' => 'sometimes|integer|min:1|max:500',
            'page' => 'sometimes|integer|min:1',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'limit' => $this->limit ? (int) $this->limit : 500,
            'page' => $this->page ? (int) $this->page : 1,
        ]);
    }
}
