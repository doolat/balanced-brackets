<?php

namespace Doolat\BalancedBrackets;

final class BracketValidator
{
    private const PAIRS = [
        ')' => '(',
        ']' => '[',
        '}' => '{'
    ];
    
    public static function isValid(string $input): bool
    {
        $stack = [];
        
        foreach (str_split($input) as $ch) {
            if (in_array($ch, self::PAIRS, true)) {
                $stack[] = $ch;
            } elseif (isset(self::PAIRS[$ch])) {
                if (array_pop($stack) !== self::PAIRS[$ch]) {
                    return false;
                }
            }
            // any other character is ignored
        }
        
        return $stack === [];
    }
}