<?php

namespace Kodooy\NameValueObject\Casts;

use Kodooy\NameValueObject\ValueObjects\Name as NameVO;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class Name implements CastsAttributes
{
    /**
     * Cast the given value to a Name value object.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return Kodooy\NameValueObject\ValueObjects\Name
     */
    public function get($model, string $key, $value, array $attributes): NameVO
    {
        return new NameVO(
            $attributes['first_name'] ?? $attributes['firstname'] ?? '',
            $attributes['last_name'] ?? $attributes['lastname'] ?? ''
        );
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return array
     */
    public function set($model, string $key, $value, array $attributes): array
    {
        if (! $value instanceof NameVO) {
            throw new InvalidArgumentException('Value must be an instance of Name.');
        }

        return [
            'first_name' => $value->first(),
            'last_name' => $value->last(),
        ];
    }
}