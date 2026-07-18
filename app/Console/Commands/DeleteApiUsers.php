<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DeleteApiUsers extends Command
{
    protected $signature   = 'delete-users';
    protected $description = 'Delete an API user by email address';

    public function handle()
    {
        $user = User::where('email', $this->ask('Enter the email address of the user delete.'))->first();

        if(!$user) {
            $this->error("User not found");
            return 1;
        }

        if($this-> confirm("Are you sure you want to delete {$user->email} ?")) {
            $user->delete();
            $this->info("User deleted successfully");
            return 0;
        } else {
            $this->info("Operation cancelled");
        }
    }
}
