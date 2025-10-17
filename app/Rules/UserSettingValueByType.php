<?php

namespace App\Rules;

use App\Models\Enums\UserSettingType;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class UserSettingValueByType implements DataAwareRule, ValidationRule
{
    protected $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $key = $this->data['settings'][explode('.', $attribute)[1]]['key'];

        switch ($key) {
            case UserSettingType::HAS_COLLAPSED_LEFT_SIDEBAR->value:
                if (! is_bool($value)) {
                    $fail('The :attribute must be a boolean.');
                }
                break;
            case UserSettingType::GET_FORUM_MAILS_ONCE_A_DAY->value:
                if (! is_bool($value)) {
                    $fail('The :attribute must be a boolean.');
                }
                break;
            default:
                $fail('The :attribute is invalid.');
                break;
        }
    }
}
