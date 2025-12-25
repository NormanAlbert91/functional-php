<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoNonDeterministicFunctionsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoNonDeterministicFunctionsRule>
 */
final class NoNonDeterministicFunctionsRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoNonDeterministicFunctionsRule();
    }

    #[Test]
    public function detectsRand(): void
    {
        $this->analyse([__DIR__ . '/data/rand.php'], [
            [
                'Function rand() is non-deterministic. Inject a random generator or pass random values as parameters',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsTime(): void
    {
        $this->analyse([__DIR__ . '/data/time.php'], [
            [
                'Function time() is non-deterministic. Inject a Clock interface or pass timestamp as parameter',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsDateTimeWithoutArgument(): void
    {
        $this->analyse([__DIR__ . '/data/datetime-now.php'], [
            [
                'new DateTime() without explicit timestamp is non-deterministic. Inject a Clock interface or use DateTimeImmutable with explicit timestamp',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsFileGetContents(): void
    {
        $this->analyse([__DIR__ . '/data/file-get-contents.php'], [
            [
                'Function file_get_contents() is non-deterministic. Inject a filesystem interface',
                5,
            ],
        ]);
    }

    #[Test]
    public function allowsDeterministicFunctions(): void
    {
        $this->analyse([__DIR__ . '/data/deterministic.php'], []);
    }
}
