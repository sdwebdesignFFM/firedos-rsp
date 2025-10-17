<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetCalendarDateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'year' => $this->year,
            'month' => $this->month,
            'day' => $this->day,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'year' => 'nullable|integer|between:1900,2100',
            'month' => 'nullable|integer|between:1,12',
            'day' => [
                'nullable',
                'integer',
                'between:1,31',
                'lte:'.cal_days_in_month(CAL_GREGORIAN, $this->month, $this->year),
            ],
        ];
    }
}
