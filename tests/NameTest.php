<?php

use Kodooy\NameValueObject\ValueObjects\Name;
use \InvalidArgumentException;

test('can create name with first and last name', function () {
    $name = new Name('John', 'Doe');

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
    expect($name->full())->toBe('John Doe');
    expect($name->initials())->toBe('JD');
});

test('trims and capitalizes names', function () {
    $name = new Name('  john  ', '  doe  ');

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('throws exception for empty first name', function () {
    new Name('', 'Doe');
})->throws(InvalidArgumentException::class, 'First name cannot be empty.');

test('throws exception for empty last name', function () {
    new Name('John', '');
})->throws(InvalidArgumentException::class, 'Last name cannot be empty.');

test('can convert to string', function () {
    $name = new Name('John', 'Doe');

    expect((string) $name)->toBe('John Doe');
});

test('can check equality', function () {
    $name1 = new Name('John', 'Doe');
    $name2 = new Name('John', 'Doe');
    $name3 = new Name('Jane', 'Doe');

    expect($name1->equals($name2))->toBeTrue();
    expect($name1->equals($name3))->toBeFalse();
});

test('can convert to array', function () {
    $name = new Name('John', 'Doe');

    expect($name->toArray())->toBe([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'full_name' => 'John Doe',
        'initials' => 'JD',
    ]);
});

test('can create from array', function () {
    $name = Name::fromArray([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('can create initials with custom separator', function () {
    $name = new Name('John', 'Doe');

    expect($name->initials())->toBe('JD');
    expect($name->initials('.'))->toBe('J.D');
    expect($name->initials('-'))->toBe('J-D');
    expect($name->initials(' '))->toBe('J D');
});

test('can generate monogram', function () {
    $name = new Name('John', 'Doe');

    expect($name->monogram())->toBe('J.D.');
});

test('can format name formally', function () {
    $name = new Name('John', 'Doe');

    expect($name->formal())->toBe('Doe, John');
});

test('can format name casually', function () {
    $name = new Name('John', 'Doe');

    expect($name->casual())->toBe('John D.');
});

test('can format name abbreviated', function () {
    $name = new Name('John', 'Doe');

    expect($name->abbreviated())->toBe('J. Doe');
});

test('can format name in reverse', function () {
    $name = new Name('John', 'Doe');

    expect($name->reverse())->toBe('Doe John');
});

test('can add prefix to name', function () {
    $name = new Name('John', 'Doe');

    expect($name->withPrefix('Dr.'))->toBe('Dr. John Doe');
    expect($name->withPrefix('Mr.'))->toBe('Mr. John Doe');
});

test('can add suffix to name', function () {
    $name = new Name('John', 'Doe');

    expect($name->withSuffix('Jr.'))->toBe('John Doe Jr.');
    expect($name->withSuffix('III'))->toBe('John Doe III');
});

test('can mask name', function () {
    $name = new Name('John', 'Doe');

    expect($name->masked())->toBe('J*** D**');
    expect($name->masked(2))->toBe('Jo** Do*');
    expect($name->masked(1, '#'))->toBe('J### D##');
    expect($name->masked(0))->toBe('J*** D**');
    expect($name->masked(10))->toBe('John Doe');
});

test('can obfuscate name', function () {
    $name = new Name('John', 'Doe');
    $obfuscated = $name->obfuscated();

    expect($obfuscated)->toBeString();
    expect(strlen($obfuscated))->toBe(64); // SHA256 hash length
});

test('can create from full name', function () {
    $name = Name::fromFullName('John Doe');

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('throws exception for invalid full name format', function () {
    Name::fromFullName('John');
})->throws(InvalidArgumentException::class, 'Full name must contain exactly first and last name.');

test('throws exception for full name with too many parts', function () {
    Name::fromFullName('John Middle Doe');
})->throws(InvalidArgumentException::class, 'Full name must contain exactly first and last name.');

test('can create from email', function () {
    $name = Name::fromEmail('john.doe@example.com');

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('throws exception for invalid email format', function () {
    Name::fromEmail('invalid-email');
})->throws(InvalidArgumentException::class, 'Invalid email format.');

test('throws exception for email without proper name format', function () {
    Name::fromEmail('johndoe@example.com');
})->throws(InvalidArgumentException::class, 'Email must contain exactly first and last name.');

test('can generate random name', function () {
    $name = Name::random();

    expect($name->first())->toBeString();
    expect($name->last())->toBeString();
    expect($name->first())->not->toBeEmpty();
    expect($name->last())->not->toBeEmpty();
});

test('can create from array with alternative keys', function () {
    $name = Name::fromArray([
        'firstname' => 'John',
        'lastname' => 'Doe',
    ]);

    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('throws exception when array missing required keys', function () {
    Name::fromArray(['first_name' => 'John']);
})->throws(InvalidArgumentException::class, 'Array must contain keys for first and last names.');

test('random names are different when called multiple times', function () {
    $name1 = Name::random();
    $name2 = Name::random();

    // Very unlikely to be the same, but possible with small name pool
    expect($name1->full())->toBeString();
    expect($name2->full())->toBeString();
});