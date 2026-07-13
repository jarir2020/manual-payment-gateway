<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Support;

use JarirAhmed\ManualPaymentGateway\Contracts\PaymentSessionStoreInterface;

final class ArrayPaymentSessionStore implements PaymentSessionStoreInterface
{
    /** @var array<string,array<string,mixed>> */
    private $items = [];

    public function save(string $key, array $payload): void
    {
        $this->items[$key] = $payload;
    }

    public function get(string $key, array $default = []): array
    {
        return $this->items[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    public function delete(string $key): void
    {
        unset($this->items[$key]);
    }
}
