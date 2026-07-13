<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Tests;

use InvalidArgumentException;
use JarirAhmed\ManualPaymentGateway\Adapters\ManualPaymentAdapter;
use JarirAhmed\ManualPaymentGateway\Adapters\SendMoneyAdapter;
use JarirAhmed\ManualPaymentGateway\GatewayManager;
use PHPUnit\Framework\TestCase;

final class GatewayManagerTest extends TestCase
{
    public function testResolvesRegisteredAdapters(): void
    {
        $manager = new GatewayManager([
            new ManualPaymentAdapter(),
            new SendMoneyAdapter(),
        ]);

        $this->assertInstanceOf(ManualPaymentAdapter::class, $manager->resolve('manual_payment'));
        $this->assertInstanceOf(SendMoneyAdapter::class, $manager->resolve('send_money'));
    }

    public function testThrowsForUnknownAlias(): void
    {
        $manager = new GatewayManager([
            new ManualPaymentAdapter(),
        ]);

        $this->expectException(InvalidArgumentException::class);
        $manager->resolve('missing_gateway');
    }
}
