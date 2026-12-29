<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 3 - CardPayment Class
 */

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return "Card ending in {$this->lastFour}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}