<?php

namespace Tests\Feature;

use Native\Mobile\Testing\Native;
use Tests\TestCase;

class PurpleListTest extends TestCase
{
    public function test_mobile_root_renders_the_configured_purplelist_webview(): void
    {
        Native::visit('/')
            ->assertElement(
                'webview',
                fn (array $node): bool => ($node['props']['src'] ?? null) === 'https://purplelist.app'
                    && ($node['props']['javascript'] ?? false) === true
                    && ($node['props']['dom_storage'] ?? false) === true
                    && ($node['props']['fullscreen'] ?? false) === true,
            );
    }
}
