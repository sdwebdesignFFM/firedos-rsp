<?php

namespace App\Http\Requests;

use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StickyNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['string', new Enum(StickyNoteType::class)],
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|max:6000',
            'color' => 'nullable|string|max:20',
            'is_pinned' => 'nullable|boolean',
            'locale' => ['required', 'string', new Enum(LocaleType::class)],
        ];
    }
}
