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
 * The paired negative of case_rows.php: one case table written into two
 * methods. The rows are the same rows, so the second table is a copy someone
 * could remove, the way two seeders carrying the same rows are, and it stays
 * asserted.
 */

final class CopiedCaseRows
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

    public function testBranchesAgain(): void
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
