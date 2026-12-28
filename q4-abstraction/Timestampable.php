<?php
declare(strict_types=1);

// Name:Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
