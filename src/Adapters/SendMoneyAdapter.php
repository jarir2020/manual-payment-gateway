<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Adapters;

final class SendMoneyAdapter extends AbstractManualGatewayAdapter
{
    public function __construct()
    {
        parent::__construct(
            'Send Money Payment',
            ['send_money', 'send-money', 'wallet_transfer'],
            true,
            true,
            'Start Payment'
        );
    }
}
