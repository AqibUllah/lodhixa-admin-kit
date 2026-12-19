<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('adminkit:create-admin {--name= : Administrator name} {--email= : Administrator email} {--password= : Administrator password (min 8 characters)} {--update : Update the user if the email already exists}')]
#[Description('Create a Lodhixa AdminKit administrator with the Super Admin role')]
class CreateAdminCommand extends Command
{
    public function handle(): int
    {
        if (! $this->ensureRolesAreSeeded()) {
            return self::FAILURE;
        }

        $name = $this->option('name') ?: ($this->input->isInteractive() ? $this->ask('Name') : null);
        $email = $this->option('email') ?: ($this->input->isInteractive() ? $this->ask('Email address') : null);

        $generatedPassword = false;
        $password = $this->option('password');

        if (blank($password)) {
            if ($this->input->isInteractive()) {
                $password = $this->secret('Password (minimum 8 characters)');

                if (! is_string($password) || $password === '') {
                    $this->error('A password is required.');

                    return self::FAILURE;
                }

                $confirmation = $this->secret('Confirm password');

                if ($password !== $confirmation) {
                    $this->error('Passwords do not match.');

                    return self::FAILURE;
                }
            } else {
                $password = Str::password(20);
                $generatedPassword = true;
            }
        }

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser && ! $this->option('update')) {
            $this->error("A user with the email [{$email}] already exists. Use --update to update this user.");

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($existingUser, $name, $email, $password): User {
            $attributes = [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'is_active' => true,
            ];

            if ($existingUser) {
                $existingUser->update($attributes);
                $user = $existingUser;
            } else {
                $user = User::query()->create($attributes);
            }

            $user->syncRoles([config('lodhixa.super_admin_role')]);

            return $user;
        });

        $this->info("Administrator [{$user->email}] is ready with the Super Admin role.");

        if ($generatedPassword) {
            $this->warn("Generated password: {$password}");
            $this->warn('Store this password securely and change it after your first login.');
        }

        return self::SUCCESS;
    }

    private function ensureRolesAreSeeded(): bool
    {
        try {
            if (Role::query()->where('name', config('lodhixa.super_admin_role'))->exists()) {
                return true;
            }

            $this->call('db:seed', ['--class' => RolesAndPermissionsSeeder::class, '--force' => true]);

            return true;
        } catch (\Throwable $exception) {
            $this->error('Unable to seed roles and permissions. Have you run `php artisan migrate`?');
            $this->line($exception->getMessage());

            return false;
        }
    }
}
