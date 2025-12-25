<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoMutatingArrayFunctionsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoMutatingArrayFunctionsRule>
 */
final class NoMutatingArrayFunctionsRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoMutatingArrayFunctionsRule();
    }

    #[Test]
    public function detectsSort(): void
    {
        $this->analyse([__DIR__ . '/data/mutating-sort.php'], [
            [
                'Function sort() mutates its input. Use [...$array] with usort() or collect and sort immutably',
                7,
            ],
        ]);
    }

    #[Test]
    public function detectsArrayPush(): void
    {
        $this->analyse([__DIR__ . '/data/mutating-array-push.php'], [
            [
                'Function array_push() mutates its input. Use spread operator: [...$array, $value]',
                7,
            ],
        ]);
    }

    #[Test]
    public function allowsArrayMap(): void
    {
        $this->analyse([__DIR__ . '/data/pure-array-map.php'], []);
    }
}
