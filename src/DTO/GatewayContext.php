<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\DTO;

final class GatewayContext
{
    /** @var array<string,mixed> */
    private $metadata;
    /** @var int */
    private $methodId;
    /** @var string */
    private $alias;
    /** @var string */
    private $name;
    /** @var float */
    private $minAmount;
    /** @var float */
    private $maxAmount;
    /** @var float */
    private $feePercent;
    /** @var string */
    private $currency;
    /** @var int */
    private $userId;

    /**
     * @param array<string,mixed> $data
     */
    public function __construct(array $data)
    {
        $this->methodId = (int) ($data['method_id'] ?? 0);
        $this->alias = (string) ($data['alias'] ?? '');
        $this->name = (string) ($data['name'] ?? '');
        $this->minAmount = (float) ($data['min_amount'] ?? 0);
        $this->maxAmount = (float) ($data['max_amount'] ?? 0);
        $this->feePercent = (float) ($data['fee_percent'] ?? 0);
        $this->currency = (string) ($data['currency'] ?? 'USD');
        $this->userId = (int) ($data['user_id'] ?? 0);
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

    public function getName(): string
    {
        return $this->name;
    }

    public function getMinAmount(): float
    {
        return $this->minAmount;
    }

    public function getMaxAmount(): float
    {
        return $this->maxAmount;
    }

    public function getFeePercent(): float
    {
        return $this->feePercent;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * @return array<string,mixed>
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function supportsAmount(float $amount): bool
    {
        if ($this->minAmount > 0 && $amount < $this->minAmount) {
            return false;
        }

        if ($this->maxAmount > 0 && $amount > $this->maxAmount) {
            return false;
        }

        return true;
    }
}
