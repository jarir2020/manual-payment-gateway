<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Adapters;

final class ManualPaymentAdapter extends AbstractManualGatewayAdapter
{
    public function __construct()
    {
        parent::__construct(
            'Manual Payment',
            ['manual_payment', 'manual', 'bank_transfer'],
            true,
            true,
            'Submit Payment'
        );
    }
}
