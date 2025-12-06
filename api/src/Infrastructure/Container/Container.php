<?php

namespace ClubVital\Infrastructure\Container;

use Closure;
use InvalidArgumentException;

class Container
{
    /** @var array<string, Closure> */
    private array $bindings = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    /** @var array<string, bool> */
    private array $shared = [];

    public function set(string $id, Closure $factory): void
    {
        $this->bindings[$id] = $factory;
        $this->shared[$id] = false;
    }

    public function singleton(string $id, Closure $factory): void
    {
        $this->bindings[$id] = $factory;
        $this->shared[$id] = true;
    }

    public function get(string $id)
    {
        if (($this->shared[$id] ?? false) && array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (!isset($this->bindings[$id])) {
            throw new InvalidArgumentException("Servicio {$id} no registrado en el contenedor");
        }

        $object = $this->bindings[$id]($this);
        if ($this->shared[$id] ?? false) {
            $this->instances[$id] = $object;
        }

        return $object;
    }
}
