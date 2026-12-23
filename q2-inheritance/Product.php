<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 2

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

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    // Defined here only, so every subclass inherits it
    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be from 0 to 100.');
        }
        $this->price -= $this->price * $percent / 100;
    }
}
