<?php

namespace YohannMarchand\NativephpCharts\Elements;

use YohannMarchand\NativephpCharts\Concerns\ResolvesThemeColors;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * One or more curves over the same labels, read with a finger on the device without asking PHP:
 * `<native:line-chart :labels="['janv.', 'févr.']" :series="[['name' => 'Ajouts', 'color' => 'primary', 'values' => [12, 30], 'area' => true]]" />`.
 * A null value leaves a gap.
 */
class LineChart extends Element
{
    use ResolvesThemeColors;

    protected string $type = 'line_chart';

    /** @var list<string> */
    protected array $labels = [];

    /** @var list<array{name: string, color: string, color_dark: string, values: list<float|null>, area: bool}> */
    protected array $series = [];

    /** @var array<string, mixed> */
    protected array $lineProps = ['height' => 200.0, 'value_suffix' => '', 'decimals' => 0];

    public static function make(): static
    {
        return new static;
    }

    /**
     * @param  array<string, mixed>  $attrs
     */
    public function applyAttributes(array $attrs): void
    {
        if (isset($attrs['labels']) && is_array($attrs['labels'])) {
            $this->labels($attrs['labels']);
        }
        if (isset($attrs['series']) && is_array($attrs['series'])) {
            $this->series($attrs['series']);
        }
        if (isset($attrs['height'])) {
            $this->lineProps['height'] = (float) $attrs['height'];
        }
        if (isset($attrs['value-suffix'])) {
            $this->lineProps['value_suffix'] = (string) $attrs['value-suffix'];
        }
        if (isset($attrs['decimals'])) {
            $this->lineProps['decimals'] = (int) $attrs['decimals'];
        }

        $this->applyA11yAttributes($attrs);
    }

    /**
     * @param  array<int|string, mixed>  $labels
     */
    public function labels(array $labels): static
    {
        $this->labels = array_values(array_map(strval(...), $labels));

        return $this;
    }

    /**
     * @param  array<int|string, mixed>  $series
     */
    public function series(array $series): static
    {
        $this->series = array_values(array_map(function (array $line): array {
            $color = $this->themeColor((string) ($line['color'] ?? 'primary'));

            return [
                'name' => (string) ($line['name'] ?? ''),
                'color' => $color['light'],
                'color_dark' => $color['dark'],
                'values' => array_values(array_map(fn (mixed $value): ?float => $value === null ? null : (float) $value, (array) ($line['values'] ?? []))),
                'area' => (bool) ($line['area'] ?? false),
            ];
        }, array_filter($series, 'is_array')));

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveProps(CallbackRegistry $registry): array
    {
        return $this->lineProps + ['data' => (string) json_encode(['labels' => $this->labels, 'series' => $this->series])];
    }
}
