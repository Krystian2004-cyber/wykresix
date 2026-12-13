<?php

namespace App\Tests\Command;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

class BackupDatabaseCommandTest extends KernelTestCase
{
    use ClockSensitiveTrait;

    private string $backupDir;

    protected function setUp(): void
    {
        $this->backupDir = self::getContainer()->getParameter('kernel.project_dir').'/var/backups/test';
        (new Filesystem())->remove($this->backupDir);
    }

    public function testKeepsOnlyTheTenNewestBackups(): void
    {
        $clock = self::mockTime('2026-12-01 03:00:00');
        $tester = new CommandTester((new Application(self::$kernel))->find('app:database:backup'));

        for ($i = 0; $i < 11; ++$i) {
            $tester->execute([]);
            $tester->assertCommandIsSuccessful();
            $clock->sleep(24 * 3600);
        }

        $backups = glob($this->backupDir.'/backup_*.db');
        sort($backups);

        $this->assertCount(10, $backups);
        $this->assertStringEndsWith('backup_20261202_030000.db', $backups[0]);
    }
}
