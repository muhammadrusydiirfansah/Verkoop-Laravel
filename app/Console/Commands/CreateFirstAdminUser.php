<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateFirstAdminUser extends Command
{
    protected $signature = 'admin:create-first-user';

    protected $description = 'Create the first active admin user through interactive prompts';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Perintah ini hanya dapat dijalankan secara interaktif.');

            return self::FAILURE;
        }

        if (User::query()->exists()) {
            $this->error('User sudah tersedia. Perintah ini hanya untuk provisioning user pertama.');

            return self::FAILURE;
        }

        $roles = Role::query()
            ->whereIn('name', ['admin', 'super_admin'])
            ->orderBy('name')
            ->get();

        if ($roles->isEmpty()) {
            $this->error('Role admin tidak tersedia. Periksa role yang sudah disiapkan sebelum mencoba kembali.');

            return self::FAILURE;
        }

        $name = $this->ask('Nama admin');
        $email = $this->ask('Email admin');
        $password = $this->secret('Password admin');
        $passwordConfirmation = $this->secret('Konfirmasi password');
        $roleName = $this->choice(
            'Pilih role',
            $roles->pluck('name')->all(),
        );

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
                'password' => ['required', 'string', 'min:12', 'confirmed'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (! $this->confirm('Buat user admin pertama dengan role '.$roleName.'?', false)) {
            $this->comment('Provisioning dibatalkan; tidak ada user yang dibuat.');

            return self::SUCCESS;
        }

        $role = $roles->firstWhere('name', $roleName);

        DB::transaction(function () use ($name, $email, $password, $role): void {
            User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role_id' => $role->id,
                'is_active' => true,
            ]);
        });

        $this->info('User admin pertama berhasil dibuat.');

        return self::SUCCESS;
    }
}
