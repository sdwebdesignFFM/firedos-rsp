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
    public function __construct(private ?string $parentId, private ?Folder $folder = null)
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
        // Get folder ID if we're updating an existing folder
        $folderId = $this->folder?->id;

        if ($this->parentId) {
            $parentFolder = Folder::findOrFail($this->parentId);

            $query = $parentFolder->children()->where('name', $value);

            if ($folderId) {
                $query->whereNot('id', $folderId);
            }

            if ($query->exists()) {
                $fail("A folder with the name '$value' already exists on the same level.");
            }
        } else {
            $query = Folder::where('name', $value)->whereNull('parent_id');

            if ($folderId) {
                $query->whereNot('id', $folderId);
            }

            if ($query->exists()) {
                $fail("A folder with the name '$value' already exists on the same level.");
            }
        }
    }
}
