<?php

namespace App\Services;

class PhoneNumberNormalizer
{
    public static function normalize(?string $phone): ?string
    {
        if (empty(trim($phone))) {
            return null;
        }

        // Remove spaces, dashes, parentheses, etc.
        $normalized = preg_replace('/[^0-9+]/', '', $phone);

        if (empty($normalized)) {
            return null;
        }

        if (str_starts_with($normalized, '08')) {
            $normalized = '+62' . substr($normalized, 1);
        } elseif (str_starts_with($normalized, '628')) {
            $normalized = '+' . $normalized;
        } elseif (str_starts_with($normalized, '8')) {
            $normalized = '+62' . $normalized;
        }

        return $normalized;
    }
}
