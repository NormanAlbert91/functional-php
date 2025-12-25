<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\Exit_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Print_;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Echo_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node>
 */
final class NoEchoRule implements Rule
{
    private const OUTPUT_FUNCTIONS = [
        'print_r',
        'var_dump',
        'var_export',
        'printf',
        'vprintf',
        'sprintf',
        'fprintf',
        'header',
        'setcookie',
        'setrawcookie',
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
        if ($node instanceof Echo_) {
            return [
                RuleErrorBuilder::message('Echo is not allowed. Return values instead of outputting them directly.')
                    ->identifier('na.functionalPhp.noEcho')
                    ->build(),
            ];
        }

        if ($node instanceof Print_) {
            return [
                RuleErrorBuilder::message('Print is not allowed. Return values instead of outputting them directly.')
                    ->identifier('na.functionalPhp.noEcho')
                    ->build(),
            ];
        }

        if ($node instanceof Exit_) {
            $kind = $node->getAttribute('kind') === Exit_::KIND_DIE ? 'die' : 'exit';
            return [
                RuleErrorBuilder::message(
                    sprintf('%s() is not allowed. Return a result or throw an exception instead.', $kind),
                )
                    ->identifier('na.functionalPhp.noEcho')
                    ->build(),
            ];
        }

        if ($node instanceof FuncCall && $node->name instanceof Name) {
            $functionName = $node->name->toLowerString();
            if (in_array($functionName, self::OUTPUT_FUNCTIONS, true)) {
                return [
                    RuleErrorBuilder::message(
                        sprintf('Function %s() produces output. Return values instead.', $functionName),
                    )
                        ->identifier('na.functionalPhp.noEcho')
                        ->build(),
                ];
            }
        }

        return [];
    }
}
