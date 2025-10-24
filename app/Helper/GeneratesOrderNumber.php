<?php

namespace App\Helper;
use Illuminate\Support\Str;

trait GeneratesOrderNumber
{
    /**
     * Generate a unique order number with a 4-character random code.
     *
     * @param string $prefix  The prefix for the order (default: "ORD-")
     * @param string|null $modelClass  The model class to check uniqueness against
     * @return string
     */
    public function generateUniqueOrderNumber(string $prefix = 'ORD-', ?string $modelClass = null): string
    {
        $modelClass = $modelClass ?? get_class($this);

        do {
            $code = $prefix . strtoupper(Str::random(4));
        } while ($modelClass::where('order_number', $code)->exists());

        return $code;
    }
}
