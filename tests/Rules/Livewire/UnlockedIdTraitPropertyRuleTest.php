<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\Rules\Livewire;

use Hihaho\PhpstanRules\Rules\Livewire\UnlockedIdTraitPropertyRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<UnlockedIdTraitPropertyRule>
 */
final class UnlockedIdTraitPropertyRuleTest extends RuleTestCase
{
    private const string TIP = 'Add #[Locked]. If the user picks this id on purpose and the server validates or scopes it, add @phpstan-ignore hihaho.livewire.unlockedIdProperty (reason).';

    /** @var list<string> */
    private array $namespaces = ['App'];

    /** @var list<string> */
    private array $excludeNamespaces = [];

    #[Override]
    protected function getRule(): Rule
    {
        return new UnlockedIdTraitPropertyRule($this->namespaces, $this->excludeNamespaces);
    }

    /**
     * Reported in the trait file, once per Livewire component that uses it.
     * Not reported: #[Locked], bool, protected, an ignore with a reason, and a
     * class that is not a Livewire component.
     */
    #[Test]
    public function flags_public_id_properties_a_trait_adds_to_a_component(): void
    {
        $this->analyse([__DIR__ . '/stubs/traits.php'], [
            [$this->message('FirstComponent', 'videoId'), 10, self::TIP],
            [$this->message('SecondComponent', 'videoId'), 10, self::TIP],
        ]);
    }

    #[Test]
    public function ignores_components_in_excluded_namespaces(): void
    {
        $this->excludeNamespaces = ['App\Livewire'];

        $this->analyse([__DIR__ . '/stubs/traits.php'], []);
    }

    #[Test]
    public function reports_nothing_when_no_namespaces_are_configured(): void
    {
        $this->namespaces = [];

        $this->analyse([__DIR__ . '/stubs/traits.php'], []);
    }

    private function message(string $class, string $property): string
    {
        return "Public Livewire property App\\Livewire\\Stubs\\Traits\\{$class}::\${$property} holds an id but is not #[Locked], so the browser can change it.";
    }
}
