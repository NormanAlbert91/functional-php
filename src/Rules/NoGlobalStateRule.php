<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\Global_;
use PhpParser\Node\Stmt\Static_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node>
 */
final class NoGlobalStateRule implements Rule
{
    private const SUPERGLOBALS = [
        'GLOBALS',
        '_SERVER',
        '_GET',
        '_POST',
        '_FILES',
        '_COOKIE',
        '_SESSION',
        '_REQUEST',
        '_ENV',
    ];

    public function getNodeType(): string
    {
        return Node::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof Global_) {
            return [
                RuleErrorBuilder::message('Global variables are not allowed. Pass dependencies as function arguments.')
                    ->identifier('na.functionalPhp.noGlobalState')
                    ->build(),
            ];
        }

        if ($node instanceof Static_ && $scope->isInClass() && $scope->getFunction() !== null) {
            return [
                RuleErrorBuilder::message('Static variables in functions are not allowed. They introduce hidden state.')
                    ->identifier('na.functionalPhp.noGlobalState')
                    ->build(),
            ];
        }

        if ($node instanceof Variable && is_string($node->name) && in_array($node->name, self::SUPERGLOBALS, true)) {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        'Superglobal $%s is not allowed. Pass required data as function arguments.',
                        $node->name,
                    ),
                )
                    ->identifier('na.functionalPhp.noGlobalState')
                    ->build(),
            ];
        }

        return [];
    }
}
