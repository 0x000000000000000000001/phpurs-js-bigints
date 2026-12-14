<?php
declare(strict_types=1);

namespace JS\BigInt;

function fromStringImpl(callable $just, mixed $nothing, string $s): mixed
{
    $s = \trim($s);
    if ($s === '') {
        return $nothing;
    }

    // Handle prefix notations
    if (\str_starts_with($s, '0b') || \str_starts_with($s, '0B')) {
        $s = \substr($s, 2);
        if (!\preg_match('/^[01]+$/', $s)) {
            return $nothing;
        }
        return $just(\gmp_init($s, 2));
    }
    if (\str_starts_with($s, '0o') || \str_starts_with($s, '0O')) {
        $s = \substr($s, 2);
        if (!\preg_match('/^[0-7]+$/', $s)) {
            return $nothing;
        }
        return $just(\gmp_init($s, 8));
    }
    if (\str_starts_with($s, '0x') || \str_starts_with($s, '0X')) {
        $s = \substr($s, 2);
        if (!\preg_match('/^[0-9a-fA-F]+$/', $s)) {
            return $nothing;
        }
        return $just(\gmp_init($s, 16));
    }

    // Check if it is a valid decimal, optionally with an exponent
    if (\preg_match('/^([-+]?\d+)(?:[eE]([-+]?\d+))?$/', $s, $matches)) {
        $base = $matches[1];
        if (isset($matches[2])) {
            $exp = (int) $matches[2];
            if ($exp > 0) {
                $base .= \str_repeat('0', $exp);
            }
        }
        return $just(\gmp_init($base, 10));
    }

    return $nothing;
}

function fromNumberImpl(callable $just, mixed $nothing, float $n): mixed
{
    if (!\is_finite($n)) {
        return $nothing;
    }
    $s = \number_format(\floor($n), 0, '.', '');
    return $just(\gmp_init($s, 10));
}

function fromInt(int $n): \GMP
{
    return \gmp_init($n, 10);
}

function toNumber(\GMP $n): float
{
    return (float) \gmp_strval($n, 10);
}

function toString(\GMP $n): string
{
    return \gmp_strval($n, 10);
}

function biAdd(\GMP $a, \GMP $b): \GMP
{
    return \gmp_add($a, $b);
}

function biMul(\GMP $a, \GMP $b): \GMP
{
    return \gmp_mul($a, $b);
}

function biZero(): \GMP
{
    return \gmp_init(0, 10);
}

function biOne(): \GMP
{
    return \gmp_init(1, 10);
}

function biSub(\GMP $a, \GMP $b): \GMP
{
    return \gmp_sub($a, $b);
}

function biMod(\GMP $a, \GMP $b): \GMP
{
    if (\gmp_cmp($b, 0) === 0) {
        return \gmp_init(0, 10);
    }
    $yy = \gmp_abs($b);
    return \gmp_div_r(\gmp_add(\gmp_div_r($a, $yy), $yy), $yy);
}

function biDiv(\GMP $a, \GMP $b): \GMP
{
    if (\gmp_cmp($b, 0) === 0) {
        return \gmp_init(0, 10);
    }
    return \gmp_div_q(\gmp_sub($a, biMod($a, $b)), $b);
}

function biDegree(\GMP $a): int
{
    return \gmp_intval(\gmp_abs($a));
}

function pow(\GMP $a, \GMP $b): \GMP
{
    $exp = \gmp_intval($b);
    if ($exp < 0) {
        return \gmp_init(0, 10);
    }
    return \gmp_pow($a, $exp);
}

#[\PhpursExport('or')]
function biOr(\GMP $a, \GMP $b): \GMP
{
    return \gmp_or($a, $b);
}

function not(\GMP $a): \GMP
{
    return \gmp_com($a);
}

#[\PhpursExport('xor')]
function biXor(\GMP $a, \GMP $b): \GMP
{
    return \gmp_xor($a, $b);
}

#[\PhpursExport('and')]
function biAnd(\GMP $a, \GMP $b): \GMP
{
    return \gmp_and($a, $b);
}

function shl(\GMP $a, \GMP $b): \GMP
{
    return \gmp_mul($a, \gmp_pow(2, \gmp_intval($b)));
}

function shr(\GMP $a, \GMP $b): \GMP
{
    return \gmp_div_q($a, \gmp_pow(2, \gmp_intval($b)));
}

function biEquals(\GMP $a, \GMP $b): bool
{
    return \gmp_cmp($a, $b) === 0;
}

function biCompare(\GMP $a, \GMP $b): int
{
    return \gmp_cmp($a, $b);
}

function fromStringAsImpl(callable $just, mixed $nothing, int $radix, string $s): mixed
{
    $s = \trim($s);
    if ($s === '') {
        return $nothing;
    }
    try {
        return $just(\gmp_init($s, $radix));
    } catch (\Throwable) {
        return $nothing;
    }
}

function fromTypeLevelInt(string $s): \GMP
{
    return \gmp_init($s, 10);
}

function asIntN(int $n, \GMP $b): \GMP
{
    $m = \gmp_pow(2, $n);
    $r = \gmp_mod($b, $m);
    if (\gmp_cmp($r, \gmp_div_q($m, 2)) >= 0) {
        $r = \gmp_sub($r, $m);
    }
    return $r;
}

function asUintN(int $n, \GMP $b): \GMP
{
    return \gmp_and($b, \gmp_sub(\gmp_pow(2, $n), 1));
}

function toStringAs(int $radix, \GMP $n): string
{
    return \gmp_strval($n, $radix);
}
