<?php

namespace App\Support;

class TextList
{
    /**
     * @return list<string>
     */
    public static function from(?string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];

        return array_values(array_filter(array_map(trim(...), $lines)));
    }

    /**
     * @param  list<string>|null  $items
     */
    public static function to(?array $items): string
    {
        return implode("\n", $items ?? []);
    }
}
