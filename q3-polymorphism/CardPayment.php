<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        $lastFourDigits = substr($this->cardNumber, -4);

        return "Card Payment ending in " . $lastFourDigits;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}