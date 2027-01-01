<?php declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SanderMuller\FluentValidation\RuleSet;

final class RequestDataEscapingRuleSetStub
{
    public function __invoke(Request $request, RuleSet $rules, callable $store): void
    {
        $rules->check($request->all());
        $rules->check($input = $request->all());
        $rules->check(['name' => $name = $request->input('name')]);
        $rules->check($store($request->all()));
        $rules->check((static function () use ($request, $store): array {
            $store($request->all());

            return [];
        })());
        $rules->check($request->collect()->each($store)->all());

        $store($input, $name);
    }
}
