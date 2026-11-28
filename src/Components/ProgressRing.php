<?php

namespace YohannMarchand\NativephpCharts\Components;

use Native\Mobile\Edge\Components\Native\NativeBladeComponent;

class ProgressRing extends NativeBladeComponent
{
    protected bool $isSelfClosing = true;

    protected function elementType(): string
    {
        return 'progress_ring';
    }
}
