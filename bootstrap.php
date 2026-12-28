<?php

declare(strict_types=1);

define('BASE_PATH', __DIR__);

/*
| ------------------
| Load Configuration
| ------------------
*/

$appConfig = require BASE_PATH . 'config/app.php';
$bdConfig = require BASE_PATH . 'config/database.php';
$modulesConfig = require BASE_PATH . 'config/modules.php';

/*
| --------------------
| Application Timezone
| --------------------
*/

date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

/*
| ---------------
| Error Reporting
| ---------------
*/

if($appConfig['debug'] ?? false){
  error_reporting(E_ALL);
  ini_set('display_errors', '1');
} else {
  error_reporting(E_ALL);
  ini_set('display_errors', '0');
}

/*
| ----------
| Autoloader
| ----------
*/

spl_autoload_register(function (string $class): void{
  $prefix = 'adminPanel\\';
  $baseDir = BASE_PATH . '/app/';

  $prefixLength = strlen($prefix);

  if(strncmp($prefix, $class, $prefixLength) !== 0){
    return;
  }

  $relativeClass = substr($class, $prefixLength);
  $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

  if(if_file($file)){
    require $file;
  }
});

/*
| --------------------------------
| Return Application Configuration
| --------------------------------
*/

return [
  'app' => $appConfig,
  'database' => $bdConfig,
  'modules' => $modulesConfig,
];