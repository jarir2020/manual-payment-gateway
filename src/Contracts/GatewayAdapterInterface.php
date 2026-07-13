<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Contracts;

use JarirAhmed\ManualPaymentGateway\DTO\GatewayContext;
use JarirAhmed\ManualPaymentGateway\DTO\PaymentIntent;
use JarirAhmed\ManualPaymentGateway\DTO\PaymentResult;

interface GatewayAdapterInterface
{
    public function getName(): string;

    /**
     * @return string[]
     */
    public function getAliases(): array;

    public function buildForm(GatewayContext $context): array;

    public function validate(array $input, GatewayContext $context): PaymentResult;

    public function finalize(PaymentIntent $intent): PaymentResult;
}
