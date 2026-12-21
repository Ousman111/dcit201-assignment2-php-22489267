<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}