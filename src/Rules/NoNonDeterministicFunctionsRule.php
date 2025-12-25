<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node\Expr>
 */
final class NoNonDeterministicFunctionsRule implements Rule
{
    private const NON_DETERMINISTIC_FUNCTIONS = [
        // Random
        'rand' => 'Inject a random generator or pass random values as parameters',
        'mt_rand' => 'Inject a random generator or pass random values as parameters',
        'random_int' => 'Inject a random generator or pass random values as parameters',
        'random_bytes' => 'Inject a random generator or pass random values as parameters',
        'shuffle' => 'Inject a random generator or pass random values as parameters',
        'str_shuffle' => 'Inject a random generator or pass random values as parameters',
        'array_rand' => 'Inject a random generator or pass random values as parameters',

        // Time
        'time' => 'Inject a Clock interface or pass timestamp as parameter',
        'microtime' => 'Inject a Clock interface or pass timestamp as parameter',
        'hrtime' => 'Inject a Clock interface or pass timestamp as parameter',
        'date' => 'Inject a Clock interface or pass timestamp as parameter',
        'gmdate' => 'Inject a Clock interface or pass timestamp as parameter',
        'strftime' => 'Inject a Clock interface or pass timestamp as parameter',
        'localtime' => 'Inject a Clock interface or pass timestamp as parameter',
        'getdate' => 'Inject a Clock interface or pass timestamp as parameter',
        'gettimeofday' => 'Inject a Clock interface or pass timestamp as parameter',

        // Filesystem
        'file_get_contents' => 'Inject a filesystem interface',
        'file_put_contents' => 'Inject a filesystem interface',
        'file' => 'Inject a filesystem interface',
        'fopen' => 'Inject a filesystem interface',
        'fread' => 'Inject a filesystem interface',
        'fwrite' => 'Inject a filesystem interface',
        'fclose' => 'Inject a filesystem interface',
        'readfile' => 'Inject a filesystem interface',
        'file_exists' => 'Inject a filesystem interface',
        'is_file' => 'Inject a filesystem interface',
        'is_dir' => 'Inject a filesystem interface',
        'mkdir' => 'Inject a filesystem interface',
        'rmdir' => 'Inject a filesystem interface',
        'unlink' => 'Inject a filesystem interface',
        'rename' => 'Inject a filesystem interface',
        'copy' => 'Inject a filesystem interface',
        'glob' => 'Inject a filesystem interface',
        'scandir' => 'Inject a filesystem interface',

        // Network
        'curl_exec' => 'Inject an HTTP client interface',
        'curl_init' => 'Inject an HTTP client interface',
        'fsockopen' => 'Inject a socket interface',
        'stream_socket_client' => 'Inject a socket interface',

        // Process
        'exec' => 'Inject a process runner interface',
        'shell_exec' => 'Inject a process runner interface',
        'system' => 'Inject a process runner interface',
        'passthru' => 'Inject a process runner interface',
        'proc_open' => 'Inject a process runner interface',

        // Other side effects
        'sleep' => 'Avoid side effects - use async patterns if needed',
        'usleep' => 'Avoid side effects - use async patterns if needed',
        'time_nanosleep' => 'Avoid side effects - use async patterns if needed',
        'mail' => 'Inject a mailer interface',
        'header' => 'Return response objects instead',
        'setcookie' => 'Return response objects instead',
    ];

    private const NON_DETERMINISTIC_CLASSES = [
        'DateTime' => 'Inject a Clock interface or use DateTimeImmutable with explicit timestamp',
        'DateTimeImmutable' => 'Pass explicit timestamp to constructor or inject a Clock interface',
    ];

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
        if ($node instanceof FuncCall && $node->name instanceof Name) {
            $functionName = $node->name->toLowerString();

            if (isset(self::NON_DETERMINISTIC_FUNCTIONS[$functionName])) {
                return [
                    RuleErrorBuilder::message(
                        sprintf(
                            'Function %s() is non-deterministic. %s',
                            $functionName,
                            self::NON_DETERMINISTIC_FUNCTIONS[$functionName],
                        ),
                    )
                        ->identifier('na.functionalPhp.noNonDeterministicFunction')
                        ->build(),
                ];
            }
        }

        if ($node instanceof New_ && $node->class instanceof Name) {
            $className = $node->class->toString();

            // Check for DateTime without arguments (uses current time)
            if (isset(self::NON_DETERMINISTIC_CLASSES[$className])) {
                $args = $node->getArgs();
                // If no arguments or first argument is 'now', it's non-deterministic
                if ($args === [] || $this->isNowArgument($args[0] ?? null, $scope)) {
                    return [
                        RuleErrorBuilder::message(
                            sprintf(
                                'new %s() without explicit timestamp is non-deterministic. %s',
                                $className,
                                self::NON_DETERMINISTIC_CLASSES[$className],
                            ),
                        )
                            ->identifier('na.functionalPhp.noNonDeterministicFunction')
                            ->build(),
                    ];
                }
            }
        }

        return [];
    }

    private function isNowArgument(?Node\Arg $arg, Scope $scope): bool
    {
        if ($arg === null) {
            return true;
        }

        $type = $scope->getType($arg->value);
        $constantStrings = $type->getConstantStrings();

        foreach ($constantStrings as $constantString) {
            if ($constantString->getValue() === 'now') {
                return true;
            }
        }

        return false;
    }
}
