<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Stmt\Property;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node>
 */
final class NoStaticPropertyRule implements Rule
{
    public function getNodeType(): string
    {
        return Node::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof Property && $node->isStatic()) {
            $names = array_map(
                static fn($prop): string => '$' . $prop->name->toString(),
                $node->props,
            );

            return [
                RuleErrorBuilder::message(
                    sprintf(
                        'Static property %s is not allowed. Static properties are global mutable state.',
                        implode(', ', $names),
                    ),
                )
                    ->identifier('na.functionalPhp.noStaticProperty')
                    ->build(),
            ];
        }

        if ($node instanceof StaticPropertyFetch) {
            return [
                RuleErrorBuilder::message('Accessing static properties is not allowed. Static properties are global mutable state.')
                    ->identifier('na.functionalPhp.noStaticProperty')
                    ->build(),
            ];
        }

        return [];
    }
}
