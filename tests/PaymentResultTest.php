<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Tests;

use JarirAhmed\ManualPaymentGateway\DTO\PaymentResult;
use PHPUnit\Framework\TestCase;

final class PaymentResultTest extends TestCase
{
    public function testSuccessFactoryCreatesSuccessfulResult(): void
    {
        $result = PaymentResult::success('ok', ['id' => 1]);

        $this->assertTrue($result->isSuccess());
        $this->assertSame('ok', $result->getMessage());
        $this->assertSame(['id' => 1], $result->getData());
        $this->assertSame([], $result->getErrors());
    }

    public function testFailureFactoryCreatesFailureResult(): void
    {
        $result = PaymentResult::failure('bad', ['missing']);

        $this->assertFalse($result->isSuccess());
        $this->assertSame('bad', $result->getMessage());
        $this->assertSame(['missing'], $result->getErrors());
    }
}
