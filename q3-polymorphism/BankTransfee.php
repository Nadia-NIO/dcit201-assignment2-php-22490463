<?php

// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 3 - Polymorphism

declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
