<?php

/** Reject host/sibling autoload leakage and unsupported runtimes when certifying this release line. */

use JohnIt\Bc\DevTools\Testing\RuntimeCompatibility;

test('the package boots its own PHP 8.5 Laravel 13 and Testbench 11 dependencies', function (): void {
    RuntimeCompatibility::assert(dirname(__DIR__, 2));
});
