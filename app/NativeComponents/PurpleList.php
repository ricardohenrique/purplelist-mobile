<?php

namespace App\NativeComponents;

use Native\Mobile\Edge\Element;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\UI\Elements\Webview;

class PurpleList extends NativeComponent
{
    public function render(): Element
    {
        return Webview::make((string) config('services.purplelist.url'))
            ->setProp('javascript', true)
            ->setProp('dom_storage', true)
            ->fill()
            ->safeArea();
    }
}
