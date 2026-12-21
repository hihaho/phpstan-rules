<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Carbon;

use Carbon\CarbonInterface;
use Carbon\CarbonInterval;
use Carbon\CarbonPeriod;
use Hihaho\PhpstanRules\ReturnTypes\CarbonStrictModeReturnTypeExtension;
use Illuminate\Support\DateFactory;
use Illuminate\Support\Facades\Date;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * {@see CarbonStrictModeReturnTypeExtension} is right only while Carbon's global strict mode stays
 * on. A call through a separate Factory instance changes only that factory, so it is not reported.
 *
 * @implements Rule<CallLike>
 */
final readonly class CarbonStrictModeOffRule implements Rule
{
    /**
     * Carbon's useStrictMode() is static and sets the global mode; Laravel's Date facade and DateFactory forward to it.
     */
    private const array GLOBAL_STRICT_MODE_CLASSES = [
        CarbonInterface::class,
        CarbonInterval::class,
        CarbonPeriod::class,
        Date::class,
        DateFactory::class,
    ];

    #[Override]
    public function getNodeType(): string
    {
        return CallLike::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if ((! $node instanceof MethodCall && ! $node instanceof StaticCall)
            || $node->isFirstClassCallable()
            || ! $node->name instanceof Identifier
            || $node->name->toLowerString() !== 'usestrictmode'
            || ! $this->canTurnStrictModeOff($node, $scope)) {
            return [];
        }

        if ($node instanceof StaticCall) {
            $calledOn = $node->class instanceof Name
                ? $scope->resolveTypeByName($node->class)
                : $scope->getType($node->class)->getObjectTypeOrClassStringObjectType();
        } else {
            $calledOn = $scope->getType($node->var);
        }

        foreach ($calledOn->getObjectClassReflections() as $classReflection) {
            if (array_any(self::GLOBAL_STRICT_MODE_CLASSES, static fn (string $class): bool => $classReflection->is($class))) {
                return [
                    RuleErrorBuilder::message("Call to {$classReflection->getDisplayName()}::useStrictMode() can turn strict mode off: the carbon-strict-mode preset types Carbon's create methods as never null, which holds only in strict mode.")
                        ->identifier('hihaho.carbon.strictModeOff')
                        ->build(),
                ];
            }
        }

        return [];
    }

    private function canTurnStrictModeOff(MethodCall|StaticCall $call, Scope $scope): bool
    {
        $argument = $call->getArgs()[0] ?? null;

        return $argument !== null && ! $scope->getType($argument->value)->isTrue()->yes();
    }
}
