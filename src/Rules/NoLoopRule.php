<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\While_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node\Stmt>
 */
final class NoLoopRule implements Rule
{
    public function getNodeType(): string
    {
        return Node\Stmt::class;
    }

    /**
     * @param Node\Stmt $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof For_) {
            return [
                RuleErrorBuilder::message('For loops are not allowed. Use array_map, array_filter, or array_reduce instead.')
                    ->identifier('na.functionalPhp.noLoop')
                    ->build(),
            ];
        }

        if ($node instanceof While_) {
            return [
                RuleErrorBuilder::message('While loops are not allowed. Use recursive functions or array functions instead.')
                    ->identifier('na.functionalPhp.noLoop')
                    ->build(),
            ];
        }

        if ($node instanceof Do_) {
            return [
                RuleErrorBuilder::message('Do-while loops are not allowed. Use recursive functions or array functions instead.')
                    ->identifier('na.functionalPhp.noLoop')
                    ->build(),
            ];
        }

        return [];
    }
}
