<?php

use Kodooy\NameValueObject\Casts\Name as NameCast;
use Kodooy\NameValueObject\ValueObjects\Name;
use Illuminate\Database\Eloquent\Model;
use \InvalidArgumentException;

class TestModel extends Model
{
    protected $casts = [
        'name' => NameCast::class,
    ];
}

test('can cast database values to name value object', function () {
    $cast = new NameCast();
    $model = new TestModel();

    $name = $cast->get($model, 'name', null, [
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    expect($name)->toBeInstanceOf(Name::class);
    expect($name->first())->toBe('John');
    expect($name->last())->toBe('Doe');
});

test('can cast name value object to database values', function () {
    $cast = new NameCast();
    $model = new TestModel();
    $name = new Name('John', 'Doe');

    $result = $cast->set($model, 'name', $name, []);

    expect($result)->toBe([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);
});

test('throws exception when setting non-name value', function () {
    $cast = new NameCast();
    $model = new TestModel();

    $cast->set($model, 'name', 'not a name object', []);
})->throws(InvalidArgumentException::class, 'Value must be an instance of Name.');