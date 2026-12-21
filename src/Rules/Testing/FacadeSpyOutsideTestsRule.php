<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Rules\Testing;

use Hihaho\PhpstanRules\Reflection\FacadeSpyMethodsClassReflectionExtension;
use Illuminate\Support\Facades\Facade;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports a facade's Mockery spy method, `shouldHaveReceived()` or `shouldNotHaveReceived()`,
 * called outside the test paths. {@see FacadeSpyMethodsClassReflectionExtension} declares them on
 * every facade, but they exist only once a test spies the facade: anywhere else the call reaches
 * the real root and fails.
 *
 * A path pattern is matched with fnmatch() against the absolute path of the analysed file. A
 * pattern that starts with `*` or `/` is used as it is; any other is relative to the working
 * directory. With no patterns configured, any file under a `tests` directory is a test.
 *
 * @implements Rule<StaticCall>
 */
final readonly class FacadeSpyOutsideTestsRule implements Rule
{
    private const array DEFAULT_TEST_PATHS = ['*/tests/*'];

    /**
     * @var list<string>
     */
    private array $testPaths;

    /**
     * @param  list<string>  $testPaths
     */
    public function __construct(
        array $testPaths,
        string $workingDirectory,
    ) {
        $this->testPaths = array_map(
            static fn (string $path): string => str_starts_with($path, '*') || str_starts_with($path, '/')
                ? $path
                : rtrim($workingDirectory, '/') . '/' . $path,
            $testPaths === [] ? self::DEFAULT_TEST_PATHS : $testPaths,
        );
    }

    #[Override]
    public function getNodeType(): string
    {
        return StaticCall::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier
            || ! in_array($node->name->toLowerString(), FacadeSpyMethodsClassReflectionExtension::METHODS, true)
            || $this->isTestFile($scope->getFile())) {
            return [];
        }

        $calledOn = $node->class instanceof Name
            ? $scope->resolveTypeByName($node->class)
            : $scope->getType($node->class)->getObjectTypeOrClassStringObjectType();

        foreach ($calledOn->getObjectClassReflections() as $classReflection) {
            if ($classReflection->is(Facade::class) && ! $classReflection->hasNativeMethod($node->name->toString())) {
                return [
                    RuleErrorBuilder::message("Call to Mockery spy method {$classReflection->getDisplayName()}::{$node->name->toString()}() outside the test paths: a facade has it only after a test spies the facade.")
                        ->identifier('hihaho.testing.facadeSpyOutsideTests')
                        ->build(),
                ];
            }
        }

        return [];
    }

    private function isTestFile(string $file): bool
    {
        return array_any($this->testPaths, static fn (string $path): bool => fnmatch($path, $file, FNM_NOESCAPE));
    }
}
