# NativePHP Charts

Native line, bar and progress ring charts for [NativePHP Mobile](https://nativephp.com) v4 EDGE screens. iOS draws them with Swift Charts (iOS 17+). On Android the elements draw nothing, so the app still builds.

## Installation

```bash
composer config repositories.nativephp-charts vcs https://github.com/yohannmarchand/nativephp-charts
composer require yohannmarchand/nativephp-charts
php artisan native:plugin:register yohannmarchand/nativephp-charts
php artisan native:plugin:list
```

Then rebuild the app with `php artisan native:run`.

## Elements

Pass lists as bound attributes (`:bars="[...]"`). Colours are theme token names from `config/native-ui.php` (`primary`, `accent`, `success`, `primary/30`…), turned into each token's light and dark colours. Plain colours (`#B23A2E`, `red-300`) work too, and an unknown name throws.

```blade
<native:progress-ring :value="0.42" :size="120" :stroke="12" color="primary" track-color="surface-variant" />

<native:bar-chart
    :bars="[['label' => 'oct.', 'value' => 4], ['label' => 'nov.', 'value' => 5, 'highlight' => true]]"
    orientation="vertical"
    color="primary"
    highlight-color="accent"
    show-values
    value-suffix=" tomes"
/>

<native:line-chart
    :labels="['juin', 'juil.', 'août']"
    :series="[
        ['name' => 'Ajouts', 'color' => 'primary', 'values' => [40, 85, 120], 'area' => true],
        ['name' => 'Retraits', 'color' => 'accent', 'values' => [0, null, 35]],
    ]"
    value-suffix=" €"
    :decimals="2"
/>
```

- **progress-ring**: a share from 0 to 1, filled clockwise from the top.
- **bar-chart**: vertical or horizontal bars, placed by position, so labels may repeat. Highlighted bars take `highlight-color`.
- **line-chart**: curves over shared labels. A `null` value leaves a gap. Dragging a finger along the chart shows the values on the device, without a round trip to PHP.

Numbers are formatted in the device's language.

## License

MIT
