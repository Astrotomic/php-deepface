<?php

use Astrotomic\DeepFace\DeepFace;
use Astrotomic\DeepFace\Enums\ColorFace;
use PHPUnit\Framework\Assert;

it('transports native argument types through JSON stdin', function (): void {
    $deepface = new class extends DeepFace
    {
        public function echoArguments(array $arguments): array
        {
            return $this->run(__DIR__.'/../Fixtures/echo_arguments.py', $arguments);
        }
    };

    $arguments = [
        'string' => "quotes: \" ' and backslash: \\ and newline: \n ä",
        'boolean' => false,
        'integer' => 42,
        'float' => 0.125,
        'null' => null,
        'enum' => ColorFace::RGB,
        'list' => [ColorFace::RGB, true, null, [1, 2]],
    ];

    Assert::assertSame([
        ...$arguments,
        'enum' => ColorFace::RGB->value,
        'list' => [ColorFace::RGB->value, true, null, [1, 2]],
    ], $deepface->echoArguments($arguments));

    Assert::assertSame([], $deepface->echoArguments([]));
});
