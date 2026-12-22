<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ProductImage implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (strlen($value) <= 255 && filter_var($value, FILTER_VALIDATE_URL)
            && in_array(strtolower(parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return;
        }

        $prefix = 'data:image/jpeg;base64,';
        if (strlen($value) <= 65535 && str_starts_with($value, $prefix)) {
            $bytes = base64_decode(substr($value, strlen($prefix)), true);
            $image = $bytes ? @getimagesizefromstring($bytes) : false;
            if ($image && $image[2] === IMAGETYPE_JPEG && min($image[0], $image[1]) > 0
                && max($image[0], $image[1]) <= 384 && str_ends_with($bytes, "\xff\xd9")) {
                return;
            }
        }

        $fail('Choose a valid product photo or enter an HTTP or HTTPS link up to 255 characters.');
    }
}
