<?php

// Name:Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 4 - Abstraction

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
