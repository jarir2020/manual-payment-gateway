# manual-payment-gateway

Reusable PHP package for manual and send-money payment flows.

## Install

```bash
composer require jarir-ahmed/manual-payment-gateway
```

## Namespace

```php
JarirAhmed\ManualPaymentGateway
```

## Example

```php
use JarirAhmed\ManualPaymentGateway\GatewayManager;
use JarirAhmed\ManualPaymentGateway\Adapters\ManualPaymentAdapter;
use JarirAhmed\ManualPaymentGateway\DTO\GatewayContext;

$manager = new GatewayManager([
    new ManualPaymentAdapter(),
]);

$adapter = $manager->resolve('manual_payment');
$form = $adapter->buildForm(new GatewayContext([
    'method_id' => 99,
    'alias' => 'manual_payment',
    'name' => 'Manual Payment',
    'min_amount' => 1,
    'max_amount' => 5000,
    'currency' => 'USD',
    'user_id' => 123,
]));
```
