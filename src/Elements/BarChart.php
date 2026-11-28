<?php

namespace YohannMarchand\NativephpCharts\Elements;

use YohannMarchand\NativephpCharts\Concerns\ResolvesThemeColors;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * Bars, vertical by default or horizontal: `<native:bar-chart :bars="[['label' => 'janv.', 'value' => 3]]" />`. A bar
 * with `'highlight' => true` takes the highlight colour, the accent by default.
 */
class BarChart extends Element
{
    use ResolvesThemeColors;

    protected string $type = 'bar_chart';

    /** @var list<array{label: string, value: float, highlight: bool}> */
    protected array $bars = [];

    /** @var array<string, mixed> */
    protected array $barProps = ['orientation' => 'vertical', 'height' => 180.0, 'value_suffix' => '', 'decimals' => 0, 'show_values' => false];

    public static function make(): static
    {
        return (new static)->color('primary')->highlightColor('accent');
    }

    /**
     * @param  array<string, mixed>  $attrs
     */
    public function applyAttributes(array $attrs): void
    {
        $this->color('primary')->highlightColor('accent');

        if (isset($attrs['bars']) && is_array($attrs['bars'])) {
            $this->bars($attrs['bars']);
        }
        if (isset($attrs['orientation'])) {
            $this->barProps['orientation'] = $attrs['orientation'] === 'horizontal' ? 'horizontal' : 'vertical';
        }
        if (isset($attrs['height'])) {
            $this->barProps['height'] = (float) $attrs['height'];
        }
        if (isset($attrs['value-suffix'])) {
            $this->barProps['value_suffix'] = (string) $attrs['value-suffix'];
        }
        if (isset($attrs['decimals'])) {
            $this->barProps['decimals'] = (int) $attrs['decimals'];
        }
        if (isset($attrs['show-values'])) {
            $this->barProps['show_values'] = filter_var($attrs['show-values'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($attrs['color'])) {
            $this->color((string) $attrs['color']);
        }
        if (isset($attrs['highlight-color'])) {
            $this->highlightColor((string) $attrs['highlight-color']);
        }

        $this->applyA11yAttributes($attrs);
    }

    /**
     * @param  array<int|string, mixed>  $bars
     */
    public function bars(array $bars): static
    {
        $this->bars = array_values(array_map(fn (mixed $bar): array => [
            'label' => (string) ($bar['label'] ?? ''),
            'value' => (float) ($bar['value'] ?? 0),
            'highlight' => (bool) ($bar['highlight'] ?? false),
        ], array_filter($bars, 'is_array')));

        return $this;
    }

    public function color(string $color): static
    {
        ['light' => $this->barProps['color'], 'dark' => $this->barProps['color_dark']] = $this->themeColor($color);

        return $this;
    }

    public function highlightColor(string $color): static
    {
        ['light' => $this->barProps['highlight_color'], 'dark' => $this->barProps['highlight_color_dark']] = $this->themeColor($color);

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveProps(CallbackRegistry $registry): array
    {
        return $this->barProps + ['data' => (string) json_encode($this->bars)];
    }
}
