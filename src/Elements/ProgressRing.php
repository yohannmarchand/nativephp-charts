<?php

namespace YohannMarchand\NativephpCharts\Elements;

use YohannMarchand\NativephpCharts\Concerns\ResolvesThemeColors;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * A ring filled from the top, clockwise, with round ends: `<native:progress-ring :value="0.42" />`. The value is a
 * share from 0 to 1; above 1 the ring stays full.
 */
class ProgressRing extends Element
{
    use ResolvesThemeColors;

    protected string $type = 'progress_ring';

    /** @var array<string, mixed> */
    protected array $ringProps = ['value' => 0.0, 'size' => 120.0, 'stroke' => 12.0];

    public static function make(): static
    {
        return (new static)->color('primary')->trackColor('surface-variant');
    }

    /**
     * @param  array<string, mixed>  $attrs
     */
    public function applyAttributes(array $attrs): void
    {
        $this->color('primary')->trackColor('surface-variant');

        if (isset($attrs['value'])) {
            $this->value((float) $attrs['value']);
        }
        if (isset($attrs['size'])) {
            $this->ringProps['size'] = (float) $attrs['size'];
        }
        if (isset($attrs['stroke'])) {
            $this->ringProps['stroke'] = (float) $attrs['stroke'];
        }
        if (isset($attrs['color'])) {
            $this->color((string) $attrs['color']);
        }
        if (isset($attrs['track-color'])) {
            $this->trackColor((string) $attrs['track-color']);
        }

        $this->applyA11yAttributes($attrs);
    }

    public function value(float $share): static
    {
        $this->ringProps['value'] = max(0.0, min(1.0, $share));

        return $this;
    }

    public function color(string $color): static
    {
        ['light' => $this->ringProps['color'], 'dark' => $this->ringProps['color_dark']] = $this->themeColor($color);

        return $this;
    }

    public function trackColor(string $color): static
    {
        ['light' => $this->ringProps['track_color'], 'dark' => $this->ringProps['track_color_dark']] = $this->themeColor($color);

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveProps(CallbackRegistry $registry): array
    {
        return $this->ringProps;
    }
}
