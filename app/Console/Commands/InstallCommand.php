<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

#[Signature('adminkit:install {--no-admin : Skip the interactive administrator prompt}')]
#[Description('Run migrations, create the storage link, seed roles and optionally create an administrator')]
class InstallCommand extends Command
{
    public function handle(): int
    {
        $this->components->info('Installing Lodhixa AdminKit');

        if ($this->confirm('Run database migrations?', default: true)) {
            $this->call('migrate', ['--force' => true]);
        }

        try {
            Artisan::call('storage:link');
            $this->components->info('Storage link is ready.');
        } catch (\Throwable $exception) {
            $this->components->warn('Storage link could not be created: '.$exception->getMessage());
        }

        $this->call('db:seed', ['--class' => RolesAndPermissionsSeeder::class, '--force' => true]);

        if (! $this->option('no-admin') && $this->confirm('Create a Super Admin account now?', default: true)) {
            return $this->call('adminkit:create-admin');
        }

        $this->components->info('Lodhixa AdminKit is installed. Create an administrator with `php artisan adminkit:create-admin`.');

        return self::SUCCESS;
    }
}
