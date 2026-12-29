<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 4 - Timestampable Trait
 */

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}