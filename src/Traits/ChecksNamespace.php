<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Traits;

use PHPStan\Analyser\Scope;

trait ChecksNamespace
{
    protected function namespaceStartsWith(Scope $scope, string $namespace): bool
    {
        return $this->scopeNamespaceMatchesPrefix($scope->getNamespace(), $namespace);
    }

    /**
     * @param  list<string>  $namespaces
     */
    protected function namespaceStartsWithAny(Scope $scope, array $namespaces): bool
    {
        return $this->namespaceMatchesAny($scope->getNamespace(), $namespaces);
    }

    /**
     * @param  list<string>  $namespaces
     */
    protected function namespaceMatchesAny(?string $namespace, array $namespaces): bool
    {
        return array_any($namespaces, fn (string $prefix) => $this->scopeNamespaceMatchesPrefix($namespace, $prefix));
    }

    private function scopeNamespaceMatchesPrefix(?string $scopeNamespace, string $namespace): bool
    {
        if ($scopeNamespace === null) {
            return false;
        }

        if ($namespace === $scopeNamespace) {
            return true;
        }

        return str_starts_with($scopeNamespace, rtrim($namespace, '\\') . '\\');
    }
}
