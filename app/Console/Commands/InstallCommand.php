<?php

namespace App\Console\Commands;

use App\Core\Installer;
use Illuminate\Console\Command;
use PDO;
use PDOException;

class InstallCommand extends Command
{
    protected $signature = 'pawmart:install
                            {--fresh : Drop all PawMart tables first (DELETES ALL DATA)}
                            {--no-demo : Do not insert the demo users and products}';

    protected $description = 'Create the MySQL tables (PDO) and insert starter categories and demo data';

    public function handle(): int
    {
        try {
            Installer::ensureDatabaseExists(config('database.connections.mysql'));

            $installer = new Installer(app(PDO::class));
            $installer->createSchema((bool) $this->option('fresh'));
            $result = $installer->seed(!$this->option('no-demo'));
        } catch (PDOException $e) {
            $this->error('Database error: '.$e->getMessage());
            $this->line('Check DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD in your .env file.');

            return self::FAILURE;
        }

        $this->info('Tables are ready.');
        if ($result['categories'] > 0) {
            $this->line("Added {$result['categories']} categories.");
        }
        if ($result['demo']) {
            $this->line('Added demo data. Log in with demo@pawmart.test / Password123');
        }

        return self::SUCCESS;
    }
}
