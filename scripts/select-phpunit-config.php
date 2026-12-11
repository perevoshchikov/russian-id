<?php

use PHPUnit\Runner\Version;

require dirname(__DIR__) . '/vendor/autoload.php';

$version = Version::id();
if (version_compare($version, '9.3', '<')) {
    $config = 'phpunit.legacy.xml.dist';
} elseif (version_compare($version, '10.0', '<')) {
    $config = 'phpunit.9.xml.dist';
} else {
    $config = 'phpunit.xml.dist';
}

exit(copy($config, 'phpunit.xml') ? 0 : 1);
