<?php

namespace App\Actions\Survey;

use Lorisleiva\Actions\Concerns\AsAction;

class ParseFormsUrl
{
    use AsAction;

    /**
     * @return array{forms_url: string, token_question_id: string|null, detected_token_value: string|null, questions: array}
     */
    public function handle(string $url): array
    {
        $url = trim($url);
        $parsedUrl = parse_url($url);

        if (! $parsedUrl || ! isset($parsedUrl['query'])) {
            return [
                'forms_url' => $url,
                'token_question_id' => null,
                'detected_token_value' => null,
                'questions' => [],
            ];
        }

        parse_str($parsedUrl['query'], $queryParams);
        $baseUrl = $this->buildBaseFormsUrl($parsedUrl, $queryParams);

        $questions = [];
        $tokenQuestionId = null;
        $detectedTokenValue = null;

        foreach ($queryParams as $key => $value) {
            if (in_array($key, ['id', 'embed', 'lang', 'origin', 'source'])) {
                continue;
            }

            if (preg_match('/^r[a-f0-9]{20,}$/i', $key)) {
                $decodedValue = urldecode($value);
                $questions[] = [
                    'id' => $key,
                    'value' => $decodedValue,
                    'label' => $this->generateQuestionLabel($decodedValue, count($questions) + 1),
                ];

                if ($tokenQuestionId === null) {
                    $tokenQuestionId = $key;
                    $detectedTokenValue = $decodedValue;
                }
            }
        }

        return [
            'forms_url' => $baseUrl,
            'token_question_id' => $tokenQuestionId,
            'detected_token_value' => $detectedTokenValue,
            'questions' => $questions,
        ];
    }

    private function generateQuestionLabel(string $value, int $index): string
    {
        if (preg_match('/^[A-Z0-9]{6,20}$/i', $value)) {
            return "Feld {$index}: \"{$value}\" (sieht aus wie Token/Code)";
        }

        $displayValue = strlen($value) > 25 ? substr($value, 0, 25).'...' : $value;

        return "Feld {$index}: \"{$displayValue}\"";
    }

    private function buildBaseFormsUrl(array $parsedUrl, array $queryParams): string
    {
        $baseUrl = ($parsedUrl['scheme'] ?? 'https').'://';
        $baseUrl .= $parsedUrl['host'] ?? 'forms.office.com';

        if (isset($parsedUrl['path'])) {
            $baseUrl .= $parsedUrl['path'];
        }

        if (isset($queryParams['id'])) {
            $baseUrl .= '?id='.urlencode($queryParams['id']);
        }

        return $baseUrl;
    }

    public static function isValidFormsUrl(string $url): bool
    {
        return str_contains($url, 'forms.office.com') ||
               str_contains($url, 'forms.microsoft.com') ||
               str_contains($url, 'forms.cloud.microsoft');
    }
}
