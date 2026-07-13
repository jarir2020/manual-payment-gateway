<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\Adapters;

use JarirAhmed\ManualPaymentGateway\Contracts\GatewayAdapterInterface;
use JarirAhmed\ManualPaymentGateway\DTO\GatewayContext;
use JarirAhmed\ManualPaymentGateway\DTO\PaymentIntent;
use JarirAhmed\ManualPaymentGateway\DTO\PaymentResult;

abstract class AbstractManualGatewayAdapter implements GatewayAdapterInterface
{
    /** @var string */
    private $name;
    /** @var string[] */
    private $aliases;
    /** @var bool */
    private $requiresSenderName;
    /** @var bool */
    private $requiresTransactionId;
    /** @var string */
    private $submitLabel;

    /**
     * @param string[] $aliases
     */
    public function __construct(string $name, array $aliases, bool $requiresSenderName, bool $requiresTransactionId, string $submitLabel)
    {
        $this->name = $name;
        $this->aliases = $aliases;
        $this->requiresSenderName = $requiresSenderName;
        $this->requiresTransactionId = $requiresTransactionId;
        $this->submitLabel = $submitLabel;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAliases(): array
    {
        return $this->aliases;
    }

    public function buildForm(GatewayContext $context): array
    {
        $fields = [
            [
                'name' => 'payment_amount',
                'label' => 'Amount',
                'type' => 'number',
                'required' => true,
                'min' => $context->getMinAmount(),
                'max' => $context->getMaxAmount(),
                'step' => '0.01',
            ],
        ];

        if ($this->requiresSenderName) {
            $fields[] = [
                'name' => 'payment_sender',
                'label' => 'Sender Name',
                'type' => 'text',
                'required' => true,
            ];
        }

        if ($this->requiresTransactionId) {
            $fields[] = [
                'name' => 'trx_id',
                'label' => 'Transaction ID',
                'type' => 'text',
                'required' => true,
            ];
        }

        return [
            'gateway' => $this->name,
            'submit_label' => $this->submitLabel,
            'fields' => $fields,
        ];
    }

    public function validate(array $input, GatewayContext $context): PaymentResult
    {
        $amount = (float) ($input['payment_amount'] ?? 0);
        if ($amount <= 0) {
            return PaymentResult::failure('Amount is required.');
        }

        if (!$context->supportsAmount($amount)) {
            return PaymentResult::failure('Amount is outside the allowed range.');
        }

        if ($this->requiresSenderName && trim((string) ($input['payment_sender'] ?? '')) === '') {
            return PaymentResult::failure('Sender name is required.');
        }

        if ($this->requiresTransactionId && trim((string) ($input['trx_id'] ?? '')) === '') {
            return PaymentResult::failure('Transaction ID is required.');
        }

        return PaymentResult::success('Gateway input accepted.', [
            'intent' => new PaymentIntent([
                'method_id' => $context->getMethodId(),
                'alias' => $context->getAlias(),
                'amount' => $amount,
                'currency' => $context->getCurrency(),
                'sender_name' => (string) ($input['payment_sender'] ?? ''),
                'transaction_id' => (string) ($input['trx_id'] ?? ''),
                'metadata' => $input,
            ]),
        ]);
    }

    public function finalize(PaymentIntent $intent): PaymentResult
    {
        return PaymentResult::success('Payment is pending manual review.', [
            'status' => 'pending_review',
            'payment' => $intent->toArray(),
        ]);
    }
}
