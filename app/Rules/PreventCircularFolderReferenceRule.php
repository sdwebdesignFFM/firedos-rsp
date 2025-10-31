<?php

namespace App\Rules;

use App\Models\Folder;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PreventCircularFolderReferenceRule implements ValidationRule
{
    public function __construct(
        private ?Folder $folder = null
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // If no folder is being updated or no parent is being set, no circular reference possible
        if (! $this->folder?->id || ! $value) {
            return;
        }

        // Can't move folder to itself
        if ($this->folder?->id === $value) {
            $fail('Cannot move a folder into itself.');

            return;
        }

        $targetParent = Folder::find($value);

        if (! $this->folder || ! $targetParent) {
            return;
        }

        // Check if the target parent is a descendant of the folder being moved
        if ($this->isDescendant($targetParent)) {
            $fail('Cannot move a folder into one of its own subfolders.');
        }
    }

    /**
     * Check if the target folder is a descendant of the source folder
     */
    private function isDescendant(Folder $targetFolder): bool
    {
        return $this->folder->descendants->contains($targetFolder);
    }
}
