<?php
namespace CharrafiMed\GlobalSearchModal\Utils;

class Highlighter
{
    public static function make(?string $text, ?string $pattern, ?string $styles = '', ?string $classes = '')
    {
        if (blank($pattern)) return $text;

        $highlightedPattern = '<span';

        if(!empty($classes)) {
            $highlightedPattern .= ' class="' . $classes . '"';
        }

        if (!empty($styles)) {
            $highlightedPattern .= ' style="' . $styles . '"';
        }

        $highlightedPattern .= '>$0</span>';

        $quoted = preg_quote($pattern, '/');

        // Only highlight matches in text nodes, never inside HTML tags
        // (e.g. searching "br" must not corrupt a "<br/>" in the result).
        $parts = preg_split('/(<[^>]*>)/', $text ?? '', -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            $parts = [$text];
        }

        foreach ($parts as $index => $part) {
            if ($part === '' || str_starts_with($part, '<')) {
                continue;
            }

            // The u modifier lets i fold non-ASCII letters (Cyrillic, Greek, accents). It makes
            // preg_replace return null on invalid UTF-8, so fall back to the byte-wise match then.
            $parts[$index] = preg_replace('/(' . $quoted . ')/iu', $highlightedPattern, $part)
                ?? preg_replace('/(' . $quoted . ')/i', $highlightedPattern, $part)
                ?? $part;
        }

        return implode('', $parts);
    }
}
