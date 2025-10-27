<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetSalesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dateFrom' => 'required|date_format:Y-m-d|before_or_equal:dateTo',
            'dateTo' => 'required|date_format:Y-m-d|after_or_equal:dateFrom',
            'limit' => 'sometimes|integer|min:1|max:500',
            'page' => 'sometimes|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'dateFrom.required' => 'The start date is required',
            'dateTo.required' => 'The end date is required',
            'dateFrom.date_format' => 'The start date must be in format Y-m-d',
            'dateTo.date_format' => 'The end date must be in format Y-m-d',
            'limit.max' => 'The limit cannot exceed 500 records',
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
