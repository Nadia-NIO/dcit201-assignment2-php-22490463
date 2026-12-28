<?php
declare(strict_types=1);

// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 2 - Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        $this->price = $this->price - ($this->price * $percent / 100);
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }
}
