<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
