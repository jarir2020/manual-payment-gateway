<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\DTO;

final class PaymentIntent
{
    /** @var array<string,mixed> */
    private $metadata;
    /** @var int */
    private $methodId;
    /** @var string */
    private $alias;
    /** @var float */
    private $amount;
    /** @var string */
    private $currency;
    /** @var string */
    private $senderName;
    /** @var string */
    private $transactionId;

    /**
     * @param array<string,mixed> $data
     */
    public function __construct(array $data)
    {
        $this->methodId = (int) ($data['method_id'] ?? 0);
        $this->alias = (string) ($data['alias'] ?? '');
        $this->amount = (float) ($data['amount'] ?? 0);
        $this->currency = (string) ($data['currency'] ?? 'USD');
        $this->senderName = (string) ($data['sender_name'] ?? '');
        $this->transactionId = (string) ($data['transaction_id'] ?? '');
        $this->metadata = is_array($data['metadata'] ?? null) ? $data['metadata'] : [];
    }

    public function getMethodId(): int
    {
        return $this->methodId;
    }

    public function getAlias(): string
    {
        return $this->alias;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getSenderName(): string
    {
        return $this->senderName;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    /**
     * @return array<string,mixed>
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'method_id' => $this->methodId,
            'alias' => $this->alias,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'sender_name' => $this->senderName,
            'transaction_id' => $this->transactionId,
            'metadata' => $this->metadata,
        ];
    }
}
