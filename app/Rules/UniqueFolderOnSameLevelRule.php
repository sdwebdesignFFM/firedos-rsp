<?php

namespace App\Rules;

use App\Models\Folder;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Checks if a folder with the same name already exists on the same level.
 */
class UniqueFolderOnSameLevelRule implements ValidationRule
{
    public function __construct(private ?string $parentId)
    {
        //
    }

    /**
     * Run the validation rule.
     * Checks if a folder with the same name already exists on the same level.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->parentId) {
            $parentFolder = Folder::findOrFail($this->parentId);

            if ($parentFolder->children()->where('name', $value)->exists()) {
                $fail("A folder with the name '$value' already exists on the same level.");
            }
        } else {
            if (Folder::where('name', $value)->whereNull('parent_id')->exists()) {
                $fail("A folder with the name '$value' already exists on the same level.");
            }
        }
    }
}
