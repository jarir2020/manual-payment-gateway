<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Tests;

use JarirAhmed\ManualPaymentGateway\Adapters\ManualPaymentAdapter;
use JarirAhmed\ManualPaymentGateway\DTO\GatewayContext;
use PHPUnit\Framework\TestCase;

final class ManualPaymentAdapterTest extends TestCase
{
    public function testBuildFormReturnsManualFields(): void
    {
        $adapter = new ManualPaymentAdapter();
        $form = $adapter->buildForm(new GatewayContext([
            'method_id' => 99,
            'alias' => 'manual_payment',
            'name' => 'Manual Payment',
            'min_amount' => 1,
            'max_amount' => 5000,
            'currency' => 'USD',
            'user_id' => 10,
        ]));

        $this->assertSame('Manual Payment', $form['gateway']);
        $this->assertSame('Submit Payment', $form['submit_label']);
        $this->assertCount(3, $form['fields']);
        $this->assertSame('payment_amount', $form['fields'][0]['name']);
        $this->assertSame('payment_sender', $form['fields'][1]['name']);
        $this->assertSame('trx_id', $form['fields'][2]['name']);
    }

    public function testValidateAcceptsRequiredFields(): void
    {
        $adapter = new ManualPaymentAdapter();
        $result = $adapter->validate([
            'payment_amount' => 150,
            'payment_sender' => 'Alice',
            'trx_id' => 'TRX-123',
        ], new GatewayContext([
            'method_id' => 99,
            'alias' => 'manual_payment',
            'name' => 'Manual Payment',
            'min_amount' => 1,
            'max_amount' => 5000,
            'currency' => 'USD',
            'user_id' => 10,
        ]));

        $this->assertTrue($result->isSuccess());
        $this->assertSame('Gateway input accepted.', $result->getMessage());
        $intent = $result->getData()['intent'];
        $this->assertSame(150.0, $intent->getAmount());
        $this->assertSame('Alice', $intent->getSenderName());
        $this->assertSame('TRX-123', $intent->getTransactionId());
    }
}
