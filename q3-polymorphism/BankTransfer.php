<?php


declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private const float FLAT_FEE = 3.50;

    public function __construct(
        private readonly string $bankName,
    )
    {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return sprintf('Bank Transfer (%s)', trim($this->bankName));
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}

