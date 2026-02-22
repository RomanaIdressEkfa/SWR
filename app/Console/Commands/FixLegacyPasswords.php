<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class FixLegacyPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:legacy-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update legacy $2a$ bcrypt hashes to $2y$ for compatibility with PHP password_verify';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Scanning for users with legacy $2a$ password hashes...');

        $users = User::where('password', 'LIKE', '$2a$%')->get();

        if ($users->isEmpty()) {
            $this->info('No users found with legacy password hashes.');
            return;
        }

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            $user->password = str_replace('$2a$', '$2y$', $user->password);
            $user->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Successfully updated ' . $users->count() . ' user passwords.');
    }
}
