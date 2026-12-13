<?php

namespace App\Command;

use Doctrine\DBAL\Connection;
use Psr\Clock\ClockInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsCommand('app:database:backup', 'Copies the database and keeps the 10 newest backups')]
#[AsPeriodicTask('1 day')]
final class DatabaseBackupCommand
{
    private const KEEP = 10;

    public function __construct(
        private readonly Connection $connection,
        private readonly ClockInterface $clock,
        #[Autowire('%kernel.project_dir%/var/backups/%kernel.environment%')]
        private readonly string $backupDir,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $filesystem = new Filesystem();
        $filesystem->mkdir($this->backupDir);

        $file = sprintf('%s/backup_%s.db', $this->backupDir, $this->clock->now()->format('Ymd_His'));
        // VACUUM INTO writes a consistent copy even while the app writes to the database.
        $this->connection->executeStatement('VACUUM INTO ?', [$file]);

        $backups = glob($this->backupDir.'/backup_*.db');
        sort($backups);
        $filesystem->remove(array_slice($backups, 0, -self::KEEP));

        $io->success(sprintf('Backup saved to %s', $file));

        return Command::SUCCESS;
    }
}
