<?php

namespace Kodooy\NameValueObject\ValueObjects;

use InvalidArgumentException;
use Stringable;

class Name implements Stringable
{
    private string $firstName;
    private string $lastName;

    public function __construct(string $firstName, string $lastName)
    {
        $this->setFirstName($firstName);
        $this->setLastName($lastName);
    }

    private function setFirstName(string $firstName): void
    {
        if (empty($firstName)) {
            throw new InvalidArgumentException('First name cannot be empty.');
        }
        $this->firstName = ucfirst(trim($firstName));
    }

    private function setLastName(string $lastName): void
    {
        if (empty($lastName)) {
            throw new InvalidArgumentException('Last name cannot be empty.');
        }
        $this->lastName = ucfirst(trim($lastName));
    }

    /**
     * Basic getters.
     */

    // First name (e.g., "John")
    public function first(): string
    {
        return $this->firstName;
    }

    // Last name (e.g., "Doe")
    public function last(): string
    {
        return $this->lastName;
    }

    // Full name (e.g., "John Doe")
    public function full(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    // Initials (e.g., "JD" or "J D" or "J-D" based on separator)
    public function initials(string $separator = ''): string
    {
        return strtoupper($this->firstName[0]) . $separator . strtoupper($this->lastName[0]);
    }

    // Monogram: F.L. (e.g., "J.D.")
    public function monogram(): string
    {
        return strtoupper($this->firstName[0]) . '.' . strtoupper($this->lastName[0]) . '.';
    }

    /**
     * Different formatting styles.
     */

    // Formal: Last, First (e.g., "Doe, John")
    public function formal(): string
    {
        return $this->lastName . ', ' . $this->firstName;
    }

    // Casual: First L. (e.g., "John D.")
    public function casual(): string
    {
        return $this->firstName . ' ' . $this->lastName[0] . '.';
    }

    // Abbreviated: F. Last (e.g., "J. Doe")
    public function abbreviated(): string
    {
        return $this->firstName[0] . '. ' . $this->lastName;
    }

    // Reverse: Last First (e.g., "Doe John")
    public function reverse(): string
    {
        return $this->lastName . ' ' . $this->firstName;
    }

    /**
     * Variations.
     */

    // Prefix First Last (e.g., "Mr. John Doe", 'Dr. John Doe')
    public function withPrefix(string $prefix): string
    {
        return $prefix . ' ' . $this->full();
    }

    // First Last Suffix (e.g., "John Doe Jr.", 'John Doe III')
    public function withSuffix(string $suffix): string
    {
        return $this->full() . ' ' . $suffix;
    }

    public function equals(Name $other): bool
    {
        return $this->firstName === $other->firstName
            && $this->lastName === $other->lastName;
    }

    /**
     * Privacy methods.
     */

    // Masked: J*** D*** (e.g., "J*** D***")
    public function masked(int $visibleChars = 1, string $maskChar = '*'): string
    {
        if ($visibleChars < 1) {
            $visibleChars = 1;
        }

        if ($visibleChars > strlen($this->firstName)) {
            $visibleChars = strlen($this->firstName);
        }

        $maskFirst = substr($this->firstName, 0, $visibleChars) . str_repeat($maskChar, max(0, strlen($this->firstName) - $visibleChars));
        $maskLast = substr($this->lastName, 0, $visibleChars) . str_repeat($maskChar, max(0, strlen($this->lastName) - $visibleChars));

        return $maskFirst . ' ' . $maskLast;
    }

    // Hash or encode the name (e.g., using sha256)
    public function obfuscated(): string
    {
        return hash('sha256', $this->full());
    }

    /**
     * Creation methods.
     */

    // Create from array with keys 'first_name' and 'last_name' or 'firstname' and 'lastname'.
    public static function fromArray(array $data): self
    {
        // Validate keys
        if ((!isset($data['first_name']) && !isset($data['firstname'])) ||
            (!isset($data['last_name']) && !isset($data['lastname']))) {
            throw new InvalidArgumentException('Array must contain keys for first and last names.');
        }

        return new self(
            $data['first_name'] ?? $data['firstname'] ?? '',
            $data['last_name'] ?? $data['lastname'] ?? ''
        );
    }

    // Create from full name string (e.g., "John Doe").
    public static function fromFullName(string $fullName): self
    {
        $parts = explode(' ', $fullName);

        // Validate parts
        if (count($parts) !== 2) {
            throw new InvalidArgumentException('Full name must contain exactly first and last name.');
        }

        return new self($parts[0], $parts[1]);
    }

    // Create from email (e.g., "john.doe@example.com").
    public static function fromEmail(string $email): self
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            throw new InvalidArgumentException('Invalid email format.');
        }

        $nameParts = explode('.', $parts[0]);
        if (count($nameParts) !== 2) {
            throw new InvalidArgumentException('Email must contain exactly first and last name.');
        }

        return new self($nameParts[0], $nameParts[1]);
    }

    // Generate a random name.
    public static function random(): self
    {
        $firstNames = ['John', 'Jane', 'Alice', 'Bob', 'Charlie', 'Diana'];
        $lastNames = ['Doe', 'Smith', 'Johnson', 'Brown', 'Davis', 'Miller'];

        $firstName = $firstNames[array_rand($firstNames)];
        $lastName = $lastNames[array_rand($lastNames)];

        return new self($firstName, $lastName);
    }

    public function toArray(): array
    {
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'full_name' => $this->full(),
            'initials' => $this->initials(),
        ];
    }

    public function __toString(): string
    {
        return $this->full();
    }
}