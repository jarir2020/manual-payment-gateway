<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway;

use InvalidArgumentException;
use JarirAhmed\ManualPaymentGateway\Adapters\ManualPaymentAdapter;
use JarirAhmed\ManualPaymentGateway\Adapters\SendMoneyAdapter;
use JarirAhmed\ManualPaymentGateway\Contracts\GatewayAdapterInterface;

final class GatewayManager
{
    /** @var array<string,GatewayAdapterInterface> */
    private $adapters = [];

    /**
     * @param GatewayAdapterInterface[] $adapters
     */
    public function __construct(array $adapters = [])
    {
        if (!count($adapters)) {
            $adapters = [
                new ManualPaymentAdapter(),
                new SendMoneyAdapter(),
            ];
        }

        foreach ($adapters as $adapter) {
            $this->register($adapter);
        }
    }

    public function register(GatewayAdapterInterface $adapter): void
    {
        foreach ($adapter->getAliases() as $alias) {
            $this->adapters[$alias] = $adapter;
        }
    }

    public function has(string $alias): bool
    {
        return isset($this->adapters[$alias]);
    }

    public function resolve(string $alias): GatewayAdapterInterface
    {
        if (!$this->has($alias)) {
            throw new InvalidArgumentException(sprintf('Unknown manual payment gateway alias "%s".', $alias));
        }

        return $this->adapters[$alias];
    }
}
