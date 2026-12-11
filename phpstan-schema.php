<?php

/** Supply Larastan schema sources owned by this module and its runtime Composer dependencies. */

use JohnIt\Bc\DevTools\StaticAnalysis\SchemaConfiguration;

require_once __DIR__.'/vendor/autoload.php';

return SchemaConfiguration::forPackage(__DIR__);
