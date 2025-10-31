<?php

namespace App\Http\Controllers;

use DateTimeZone;
use Illuminate\Http\JsonResponse;

class TimezoneController extends Controller
{
    /**
     * Get all available timezones with their current offset
     */
    public function index(): JsonResponse
    {
        $timezones = [];

        // Get the user's timezone to show in the default option
        $userTimezone = auth()->user()->timezone ?? 'UTC';

        // Add the default option with user's timezone info
        $timezones[] = [
            'value' => null,
            'label' => "Use my timezone ({$userTimezone})",
            'offset' => null,
        ];

        foreach (timezone_identifiers_list() as $timezone) {
            try {
                $tz = new DateTimeZone($timezone);
                $now = new \DateTime('now', $tz);
                $offset = $tz->getOffset($now);
                $offsetHours = $offset / 3600;

                // Format offset as +HH:MM or -HH:MM
                $offsetPrefix = $offsetHours >= 0 ? '+' : '';
                $offsetFormatted = sprintf(
                    '%s%02d:%02d',
                    $offsetPrefix,
                    floor(abs($offsetHours)),
                    abs(($offset % 3600) / 60)
                );

                // Create a more readable label
                $label = str_replace(['/', '_'], [' / ', ' '], $timezone);
                $label = sprintf('%s (UTC%s)', $label, $offsetFormatted);

                $timezones[] = [
                    'value' => $timezone,
                    'label' => $label,
                    'offset' => $offset,
                ];
            } catch (\Exception $e) {
                // Skip invalid timezones
                continue;
            }
        }

        // Sort by offset, then by name
        usort($timezones, function ($a, $b) {
            // Keep the null option first
            if ($a['value'] === null) {
                return -1;
            }
            if ($b['value'] === null) {
                return 1;
            }

            // Sort by offset first
            if ($a['offset'] !== $b['offset']) {
                return $a['offset'] <=> $b['offset'];
            }

            // Then by label
            return $a['label'] <=> $b['label'];
        });

        return response()->json($timezones);
    }
}
