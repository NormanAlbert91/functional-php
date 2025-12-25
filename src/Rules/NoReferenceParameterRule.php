<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node>
 */
final class NoReferenceParameterRule implements Rule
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
        if (!$node instanceof Function_ && !$node instanceof ClassMethod) {
            return [];
        }

        $errors = [];

        foreach ($node->getParams() as $param) {
            if ($param->byRef && $param->var instanceof Node\Expr\Variable && is_string($param->var->name)) {
                $errors[] = RuleErrorBuilder::message(
                    sprintf(
                        'Parameter $%s is passed by reference. Reference parameters allow mutation. Return new values instead.',
                        $param->var->name,
                    ),
                )
                    ->identifier('na.functionalPhp.noReferenceParameter')
                    ->build();
            }
        }

        return $errors;
    }
}
