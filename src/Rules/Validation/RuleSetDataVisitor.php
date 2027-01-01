<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Validation;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\BinaryOp\Coalesce;
use PhpParser\Node\Expr\Cast;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Identifier;
use PhpParser\NodeVisitorAbstract;

/**
 * Marks the expressions that supply the data argument of a `check()` or `validate()` call, and stores
 * the object that the call is made on. Only shapes that cannot pass the data elsewhere are followed:
 * not an assignment, a closure body or a chained call with arguments, such as `->each($store)`.
 */
final class RuleSetDataVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'hihahoRuleSetDataReceiver';

    #[Override]
    public function enterNode(Node $node): null
    {
        if (($node instanceof MethodCall || $node instanceof NullsafeMethodCall)
            && $node->name instanceof Identifier
            && in_array($node->name->toLowerString(), ['check', 'validate'], true)
            && ! $node->isFirstClassCallable()) {
            foreach ($node->getArgs() as $position => $arg) {
                if ($this->isDataArgument($arg, $position)) {
                    $this->mark($arg->value, $node->var);
                }
            }
        }

        return null;
    }

    private function isDataArgument(Arg $arg, int $position): bool
    {
        return $arg->name instanceof Identifier
            ? $arg->name->name === 'data'
            : $position === 0 && ! $arg->unpack;
    }

    private function mark(Expr $expr, Expr $receiver): void
    {
        $expr->setAttribute(self::ATTRIBUTE, $receiver);

        foreach ($this->partsOf($expr) as $part) {
            $this->mark($part, $receiver);
        }
    }

    /**
     * @return list<Expr>
     */
    private function partsOf(Expr $expr): array
    {
        return match (true) {
            $expr instanceof MethodCall, $expr instanceof NullsafeMethodCall => $expr->args === [] ? [$expr->var] : [],
            $expr instanceof Array_ => array_column($expr->items, 'value'),
            $expr instanceof Cast => [$expr->expr],
            $expr instanceof Coalesce => [$expr->left, $expr->right],
            $expr instanceof Ternary => [$expr->if ?? $expr->cond, $expr->else],
            default => [],
        };
    }
}
