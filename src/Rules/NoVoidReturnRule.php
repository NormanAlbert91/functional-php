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
final class NoVoidReturnRule implements Rule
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

        // Skip constructors and destructors
        if ($node instanceof ClassMethod) {
            $name = $node->name->toLowerString();
            if (in_array($name, ['__construct', '__destruct', '__clone'], true)) {
                return [];
            }
        }

        $returnType = $node->getReturnType();

        if ($returnType === null) {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        '%s %s() must have a return type. Functions without return values have side effects.',
                        $node instanceof ClassMethod ? 'Method' : 'Function',
                        $node->name->toString(),
                    ),
                )
                    ->identifier('na.functionalPhp.noVoidReturn')
                    ->build(),
            ];
        }

        if ($returnType instanceof Node\Identifier && $returnType->toLowerString() === 'void') {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        '%s %s() returns void. Pure functions must return a value.',
                        $node instanceof ClassMethod ? 'Method' : 'Function',
                        $node->name->toString(),
                    ),
                )
                    ->identifier('na.functionalPhp.noVoidReturn')
                    ->build(),
            ];
        }

        if ($returnType instanceof Node\Identifier && $returnType->toLowerString() === 'never') {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        '%s %s() returns never. Pure functions must return a value.',
                        $node instanceof ClassMethod ? 'Method' : 'Function',
                        $node->name->toString(),
                    ),
                )
                    ->identifier('na.functionalPhp.noVoidReturn')
                    ->build(),
            ];
        }

        return [];
    }
}
