<?php

declare(strict_types=1);

$config = require dirname(__DIR__) . 'bootstrap.php';

$app = new \adminPanel\Core\App($config);

$app->run();