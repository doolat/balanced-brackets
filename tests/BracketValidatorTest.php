<?php

namespace Doolat\BalancedBrackets\Tests;

use Doolat\BalancedBrackets\BracketValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BracketValidatorTest extends TestCase
{
    #[DataProvider('cases')]
    public function testIsValid(string $input, bool $expected): void
    {
        $this->assertSame($expected, BracketValidator::isValid($input));
    }
    
    public static function cases(): array
    {
        return [
            ['()()', true],
            ['(())', true],
            ['({[]})', true],
            ['', true],
            ['(()', false],
            ['())(', false],
            ['(]', false],
        ];
    }
}