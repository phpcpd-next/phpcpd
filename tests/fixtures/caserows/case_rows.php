<?php

declare(strict_types=1);
/*
 * This file is part of PhpcpdNext.
 *
 * (c) 2026 Luciano Federico Pereira
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*
 * Two case tables written as calls, one statement per case. Every row has the
 * same shape and no row of one table is a row of the other: the only thing the
 * two methods share is the shape of an assertion, so they are two tables of
 * the same shape, not a copy.
 */

final class CaseRows
{
    public function testBranches(): void
    {
        $this->assertSame(2, $this->complexityOf('if ($a) { return 1; } return 2;'));
        $this->assertSame(3, $this->complexityOf('if ($a && $b) { return 1; } return 2;'));
        $this->assertSame(2, $this->complexityOf('foreach ($a as $x) { echo $x; }'));
        $this->assertSame(2, $this->complexityOf('try { return 1; } catch (\Throwable $e) { return 2; }'));
        $this->assertSame(2, $this->complexityOf('while ($a) { $a--; }'));
        $this->assertSame(2, $this->complexityOf('for ($i = 0; $i < 3; $i++) {}'));
        $this->assertSame(3, $this->complexityOf('if ($a || $b) { return 1; } return 2;'));
        $this->assertSame(2, $this->complexityOf('if ($a) {} return 1;'));
    }

    public function testExpressions(): void
    {
        $this->assertSame(2, $this->complexityOf('return $a ? 1 : 2;'));
        $this->assertSame(2, $this->complexityOf('return $a ?: 2;'));
        $this->assertSame(1, $this->complexityOf('return $a ?? 2;'));
        $this->assertSame(4, $this->complexityOf('return match ($a) { 1 => "a", 2 => "b", default => "c" };'));
        $this->assertSame(3, $this->complexityOf('return match ($a) { 1 => ["k" => "v"], default => [] };'));
        $this->assertSame(1, $this->complexityOf('return \N\Other::for($a);'));
        $this->assertSame(1, $this->complexityOf('return $this->run(default: 1);'));
        $this->assertSame(1, $this->complexityOf('return 1;'));
    }

    private function assertSame(int $expected, int $actual): void
    {
        if ($expected !== $actual) {
            throw new LogicException('mismatch');
        }
    }

    private function complexityOf(string $code): int
    {
        return substr_count($code, 'if') + 1;
    }
}
