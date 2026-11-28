<?php

namespace YohannMarchand\NativephpCharts\Concerns;

use InvalidArgumentException;
use Native\Mobile\Edge\TailwindParser;

/**
 * Colours are written as theme token names (`primary`, `accent`, `primary-soft`, with an optional opacity such as
 * `primary/30`), resolved here into the light and dark hex of the app's theme, so a chart follows dark mode like any
 * `bg-theme-*` class. Any other colour (`#B23A2E`, `red-300`) is used in both modes.
 */
trait ResolvesThemeColors
{
    /**
     * @return array{light: string, dark: string}
     *
     * @throws InvalidArgumentException when the colour is neither a theme token nor a colour, rather than letting
     *                                  the chart draw it black
     */
    protected function themeColor(string $color): array
    {
        $style = TailwindParser::parse('bg-theme-'.$color);

        if (isset($style['bg'])) {
            return ['light' => (string) $style['bg'], 'dark' => (string) ($style['dark']['bg'] ?? $style['bg'])];
        }

        $hex = TailwindParser::resolveColorValue($color)
            ?? throw new InvalidArgumentException("[{$color}] is neither a theme token nor a colour.");

        return ['light' => $hex, 'dark' => $hex];
    }
}
