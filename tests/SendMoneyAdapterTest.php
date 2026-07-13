<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Tests;

use JarirAhmed\ManualPaymentGateway\Adapters\SendMoneyAdapter;
use JarirAhmed\ManualPaymentGateway\DTO\GatewayContext;
use PHPUnit\Framework\TestCase;

final class SendMoneyAdapterTest extends TestCase
{
    public function testBuildFormReturnsSendMoneyFields(): void
    {
        $adapter = new SendMoneyAdapter();
        $form = $adapter->buildForm(new GatewayContext([
            'method_id' => 100,
            'alias' => 'send_money',
            'name' => 'Send Money Payment',
            'min_amount' => 5,
            'max_amount' => 10000,
            'currency' => 'BDT',
            'user_id' => 44,
        ]));

        $this->assertSame('Start Payment', $form['submit_label']);
        $this->assertCount(3, $form['fields']);
    }

    public function testValidateRejectsMissingTransactionId(): void
    {
        $adapter = new SendMoneyAdapter();
        $result = $adapter->validate([
            'payment_amount' => 250,
            'payment_sender' => 'Bob',
        ], new GatewayContext([
            'method_id' => 100,
            'alias' => 'send_money',
            'name' => 'Send Money Payment',
            'min_amount' => 5,
            'max_amount' => 10000,
            'currency' => 'BDT',
            'user_id' => 44,
        ]));

        $this->assertFalse($result->isSuccess());
        $this->assertSame('Transaction ID is required.', $result->getMessage());
    }
}
