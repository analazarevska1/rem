<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Shape of the input only. The money rules live in App\Services\InvestmentService. */
class SaveInvestmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:80'],
            'amounts' => ['nullable', 'array', 'max:100'],
            'amounts.*' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => __('app.errors.too_long'),
            'amounts.*.integer' => __('app.errors.whole_euros'),
            'amounts.*.min' => __('app.errors.whole_euros'),
            'amounts.*.max' => __('app.errors.too_large'),
        ];
    }
}
