<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\Variable;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node\Expr>
 */
final class ImmutableVariableRule implements Rule
{
    public function getNodeType(): string
    {
        return Node\Expr::class;
    }

    /**
     * @param Node\Expr $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node instanceof Assign && !$node instanceof AssignOp && !$node instanceof AssignRef) {
            return [];
        }

        $var = $node->var;

        if (!$var instanceof Variable) {
            return [];
        }

        if (!is_string($var->name)) {
            return [];
        }

        $variableName = $var->name;

        // Skip superglobals
        if (in_array($variableName, ['_GET', '_POST', '_SERVER', '_FILES', '_COOKIE', '_SESSION', '_REQUEST', '_ENV', 'GLOBALS'], true)) {
            return [];
        }

        // Skip $this
        if ($variableName === 'this') {
            return [];
        }

        // Check if variable already exists in scope
        if ($scope->hasVariableType($variableName)->yes()) {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        'Variable $%s is being reassigned. Variables should be immutable.',
                        $variableName,
                    ),
                )
                    ->identifier('na.functionalPhp.immutableVariable')
                    ->build(),
            ];
        }

        return [];
    }
}
