<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Property;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Class_>
 */
final class RequireReadonlyClassRule implements Rule
{
    public function getNodeType(): string
    {
        return Class_::class;
    }

    /**
     * @param Class_ $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        // Anonymous classes
        if ($node->name === null) {
            return $this->checkProperties($node, 'Anonymous class');
        }

        $className = $node->name->toString();

        // If class is readonly, all properties are automatically readonly
        if ($node->isReadonly()) {
            return [];
        }

        return $this->checkProperties($node, $className);
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function checkProperties(Class_ $node, string $className): array
    {
        $errors = [];

        foreach ($node->stmts as $stmt) {
            if (!$stmt instanceof Property) {
                continue;
            }

            // Skip static properties (handled by NoStaticPropertyRule)
            if ($stmt->isStatic()) {
                continue;
            }

            if (!$stmt->isReadonly()) {
                $names = array_map(
                    static fn($prop): string => '$' . $prop->name->toString(),
                    $stmt->props,
                );

                $errors[] = RuleErrorBuilder::message(
                    sprintf(
                        'Property %s in class %s must be readonly. Mutable properties break immutability.',
                        implode(', ', $names),
                        $className,
                    ),
                )
                    ->identifier('na.functionalPhp.requireReadonlyClass')
                    ->build();
            }
        }

        return $errors;
    }
}
