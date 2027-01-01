<?php declare(strict_types=1);

namespace SanderMuller\FluentValidation;

use Illuminate\Http\Request;

final class RuleSet
{
    /**
     * @param  array<array-key, mixed>|Request  $data
     * @param  array<array-key, mixed>  $messages
     */
    public function check(array|Request $data, array $messages = []): mixed
    {
        return [$data, $messages];
    }

    /**
     * @param  array<array-key, mixed>|Request  $data
     */
    public function validate(array|Request $data): mixed
    {
        return $data;
    }

    /**
     * @param  array<array-key, mixed>  $data
     */
    public function prepare(array $data): mixed
    {
        return $data;
    }
}
