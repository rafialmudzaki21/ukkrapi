<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat user admin untuk Filament panel';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->ask('Nama admin?', 'Admin Garuda Hustler');
        $email = $this->ask('Email admin?', 'admin@garudahustler.local');
        $password = $this->secret('Password?');

        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah terdaftar!');
            return;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('User admin berhasil dibuat!');
        $this->info("Email: $email");
    }
}
