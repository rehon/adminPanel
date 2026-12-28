<?php

declare(strict_types=1);

namespace adminPanel\Core;

class App
{
  private array $config;

  private Config $settings;

  private Router $router;

  public function __construct(array $config)
  {
    $this->config = $config;

    $this->settings = new Config($config);

    $this->router = new Router();
  }

  public function run(): void
  {
    $request = new Request();

    $this->router->dispatch($request);
  }

  public function config(): Config
  {
    return $this->settings;
  }
  
  public function router(): Router
  {
    return $this->router;
  }
}