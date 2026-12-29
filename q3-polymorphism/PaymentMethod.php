<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 3 - PaymentMethod Interface
 */

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}