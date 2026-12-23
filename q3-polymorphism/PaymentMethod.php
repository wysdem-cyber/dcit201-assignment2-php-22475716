<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
