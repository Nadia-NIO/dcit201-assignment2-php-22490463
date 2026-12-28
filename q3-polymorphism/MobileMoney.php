<?php

// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 3 - Polymorphism

declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (strlen($phone) != 10 || $phone[0] != '0') {
            throw new InvalidArgumentException("Phone number must contain 10 digits and start with 0.");
        }

        for ($i = 0; $i < 10; $i++) {
            if ($phone[$i] < '0' || $phone[$i] > '9') {
                throw new InvalidArgumentException("Phone number must contain only digits.");
            }
        }
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
