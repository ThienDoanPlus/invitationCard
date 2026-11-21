<?php

declare(strict_types=1);

use InvitationCard\Core\App;
use InvitationCard\Tests\TestRunner;

$basePath = dirname(__DIR__);

spl_autoload_register(static function (string $class) use ($basePath): void {
    $prefix = 'InvitationCard\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    if (str_starts_with($relative, 'Tests\\')) {
        $file = $basePath . '/tests/' . str_replace('\\', '/', substr($relative, 6)) . '.php';
    } else {
        $file = $basePath . '/src/' . str_replace('\\', '/', $relative) . '.php';
    }
    if (is_file($file)) {
        require_once $file;
    }
});

App::boot($basePath);

$runner = new TestRunner();
$unitFiles = glob($basePath . '/tests/Unit/*Test.php') ?: [];
sort($unitFiles);

foreach ($unitFiles as $testFile) {
    $suiteFn = require $testFile;
    if (is_callable($suiteFn)) {
        $suiteFn($runner);
    }
}

exit($runner->summary());
