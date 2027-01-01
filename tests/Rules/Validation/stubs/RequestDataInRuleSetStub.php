<?php declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SanderMuller\FluentValidation\RuleSet;

final class RequestDataInRuleSetStub
{
    public function __invoke(Request $request, RuleSet $rules): void
    {
        $rules->check($request->all());
        $rules->validate($request->only(['name']));
        $rules->check(['name' => $request->input('name')]);
        $rules->check(messages: [], data: $request->all());

        $rules->check($this->store($request->all()));
        $rules->check([], $request->only(['name']));
        $rules->prepare($request->all());
        $this->check($request->all());
        $rules->check($request->all())->merge($request->all());

        $rules?->check((array) ($request->input('user') ?? $request->collect()->toArray()));
        $rules->validate($request->boolean('full') ? $request->all() : []);
    }

    /**
     * @param  array<array-key, mixed>  $data
     * @return array<array-key, mixed>
     */
    private function store(array $data): array
    {
        return $data;
    }

    /**
     * @param  array<array-key, mixed>  $data
     */
    private function check(array $data): void
    {
        $this->store($data);
    }
}
