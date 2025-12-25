<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<FuncCall>
 */
final class NoMutatingArrayFunctionsRule implements Rule
{
    private const MUTATING_FUNCTIONS = [
        'sort' => 'Use [...$array] with usort() or collect and sort immutably',
        'rsort' => 'Use array_reverse() on a sorted copy',
        'asort' => 'Use [...$array] with uasort() or sort immutably',
        'arsort' => 'Use [...$array] with uasort() or sort immutably',
        'ksort' => 'Use [...$array] with uksort() or sort immutably',
        'krsort' => 'Use [...$array] with uksort() or sort immutably',
        'usort' => 'Create a copy first: $sorted = [...$array]; usort($sorted, ...)',
        'uasort' => 'Create a copy first: $sorted = [...$array]; uasort($sorted, ...)',
        'uksort' => 'Create a copy first: $sorted = [...$array]; uksort($sorted, ...)',
        'shuffle' => 'Use a pure shuffle implementation that returns a new array',
        'array_push' => 'Use spread operator: [...$array, $value]',
        'array_pop' => 'Use array_slice($array, 0, -1) for the array, end($array) for the value',
        'array_shift' => 'Use array_slice($array, 1) for the array, $array[0] for the value',
        'array_unshift' => 'Use spread operator: [$value, ...$array]',
        'array_splice' => 'Use array_slice() and spread operator to build new array',
        'array_multisort' => 'Sort arrays immutably using array_map and usort on copies',
        'array_walk' => 'Use array_map() instead',
        'array_walk_recursive' => 'Use array_map() with recursion instead',
    ];

    public function getNodeType(): string
    {
        return FuncCall::class;
    }

    /**
     * @param FuncCall $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node->name instanceof Name) {
            return [];
        }

        $functionName = $node->name->toLowerString();

        if (!isset(self::MUTATING_FUNCTIONS[$functionName])) {
            return [];
        }

        return [
            RuleErrorBuilder::message(
                sprintf(
                    'Function %s() mutates its input. %s',
                    $functionName,
                    self::MUTATING_FUNCTIONS[$functionName],
                ),
            )
                ->identifier('na.functionalPhp.noMutatingArrayFunction')
                ->build(),
        ];
    }
}
