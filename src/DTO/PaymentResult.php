<?php

declare(strict_types=1);

namespace JarirAhmed\ManualPaymentGateway\DTO;

final class PaymentResult
{
    /** @var bool */
    private $success;
    /** @var string */
    private $message;
    /** @var array<string,mixed> */
    private $data;
    /** @var string[] */
    private $errors;

    /**
     * @param array<string,mixed> $data
     * @param string[] $errors
     */
    public function __construct(bool $success, string $message = '', array $data = [], array $errors = [])
    {
        $this->success = $success;
        $this->message = $message;
        $this->data = $data;
        $this->errors = $errors;
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function success(string $message = '', array $data = []): self
    {
        return new self(true, $message, $data);
    }

    /**
     * @param string[] $errors
     */
    public static function failure(string $message, array $errors = []): self
    {
        return new self(false, $message, [], $errors);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array<string,mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @return string[]
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
