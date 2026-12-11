<?php

/** Check this package's real schema source ownership independently of migration execution. */

use JohnIt\Bc\DevTools\StaticAnalysis\SchemaConfiguration;
use JohnIt\Bc\DevTools\StaticAnalysis\SchemaDiscovery;

test('exposes its real migration sources to module scoped Larastan analysis', function (): void {
    $root = dirname(__DIR__, 2);
    $sources = SchemaDiscovery::forPackage($root);
    $parameters = SchemaConfiguration::forPackage($root)['parameters'];
    $expected = [];

    expect($sources)->toHaveKey('john-it-com/bc-ui-runtime');
    foreach ($expected as $directory) {
        expect($parameters['databaseMigrationsPath'])->toContain(realpath($directory));
    }
    expect($parameters['databaseMigrationsPath'])->not->toBeEmpty();
    expect($parameters['squashedMigrationsPath'])->not->toBeEmpty();
});
