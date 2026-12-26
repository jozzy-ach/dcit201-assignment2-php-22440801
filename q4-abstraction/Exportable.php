<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
