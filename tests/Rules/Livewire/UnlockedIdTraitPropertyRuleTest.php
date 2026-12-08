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

    /**
     * A trait is read only when its own file is analysed.
     */
    private const array FILES = [
        __DIR__ . '/stubs/traits.php',
        __DIR__ . '/stubs/traits-outside-namespace.php',
    ];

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
     * The component's namespace is checked, not the trait's: a trait from
     * outside the configured namespaces is reported, and a component outside
     * them is not. Not reported: #[Locked], bool, protected, an ignore with a
     * reason, a class that is not a Livewire component, and a property the
     * component declares again.
     */
    #[Test]
    public function flags_public_id_properties_a_trait_adds_to_a_component(): void
    {
        $this->analyse(self::FILES, [
            [$this->message('FirstComponent', 'videoId'), 11, self::TIP],
            [$this->message('SecondComponent', 'videoId'), 11, self::TIP],
            [$this->message('UsesTraitFromOutside', 'folderId'), 10, self::TIP],
            [$this->message('UsesPromotingTrait', 'promotedVideoId'), 62, self::TIP],
        ]);
    }

    #[Test]
    public function ignores_components_in_excluded_namespaces(): void
    {
        $this->excludeNamespaces = ['App\Livewire'];

        $this->analyse(self::FILES, []);
    }

    #[Test]
    public function reports_nothing_when_no_namespaces_are_configured(): void
    {
        $this->namespaces = [];

        $this->analyse(self::FILES, []);
    }

    private function message(string $class, string $property): string
    {
        return "Public Livewire property App\\Livewire\\Stubs\\Traits\\{$class}::\${$property} holds an id but is not #[Locked], so the browser can change it.";
    }
}
