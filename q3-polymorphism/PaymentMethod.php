<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}