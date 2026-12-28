<?php

declare(strict_types=1);

namespace adminPanel\Core;

class Config
{
  private array $items = [];

  public function __construct(array $items = [])
  {
    $this->items = $items;
  }

  public function get(string $key, $default = null)
  {
    $keys = explode('.', $key);
    $value = $this->items;

    foreach($keys as $part){
      if(!is_array($value) || !array_key_exists($part, $value)){
        return $default;
      }

      $value = $value[$part];
    }

    return $value;
  }

  public function set(string $key, $value): void
  {
    $keys = explode('.', $key);
    $current = $this->items;

    foreach($keys as $part){
      if(!isset($current[$part]) || !is_array($current[$part])){
        $current[$part] = [];
      }

      $current = &$current[$part];
    }

    $current = $value;
  }

  public function has(string $key): bool
  {
    $keys = explode('.', $key);
    $value = $this->items;

    foreach($keys as $part){
      if(!is_array($value) || !array_key_exists($part, $value)){
        return false;
      }

      $value = $value[$part];
    }

    return true;
  }

  public function all(): array
  {
    return $this->items;
  }
}