<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Contracts;

interface PaymentSessionStoreInterface
{
    public function save(string $key, array $payload): void;

    public function get(string $key, array $default = []): array;

    public function has(string $key): bool;

    public function delete(string $key): void;
}
