<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 4 - Exportable Interface
 */

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}