<?php

return[
  /*
  | -----------
  | Application
  | -----------
  */

  'name' => 'admin Panel',

  'version' => '1.0.0',

  'environment' => 'development',

  'debug' => true,

  'url' => 'http://localhost:8000',

  'admin_path' => '/admin',
  
  'timezone' => 'Asia/Yekaterinburg',

  /*
  | ------------
  | Localization
  | ------------
  */

  'local' => 'ru',

  'fallback_local' => 'ru',

  /*
  | --------
  | Security
  | --------
  */

  'session_name' => 'adminPanelSession',

  /*
  | -----
  | Paths
  | -----
  */

  'paths' => [
    'root' => dirname(__DIR__),

    'app' => dirname(__DIR__) . '/app',

    'storage' => dirname(__DIR__) . '/storage',

    'logs' => dirname(__DIR__) . '/storage/logs',

    'cache' => dirname(__DIR__) . '/storage/cache',

    'uploads' => dirname(__DIR__) . '/storage/uploads',
  ],
];